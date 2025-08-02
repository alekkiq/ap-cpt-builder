<?php
/**
 * Handles the registration of the custom post types created on the ACF options page.
 *
 * @since 1.0.0
 */

add_action('acf/init', function () {
   add_action('init', 'ap_register_post_types');
});

function ap_register_post_types() {
   $post_types = get_field('ap_cpt_post_types', 'option');

   if (!$post_types || !is_array($post_types)) {
       return;
   }

   foreach ($post_types as $pt) {
       // Required fields
       $slug           = sanitize_title($pt['slug']);
       $singular       = $pt['singular_label'] ?? ucfirst($slug);
       $plural         = $pt['plural_label'] ?? $singular . 's';

       // Register the CPT
       register_post_type($slug, [
           'labels' => [
               'name'               => $plural,
               'singular_name'      => $singular,
               'add_new'            => 'Add New',
               'add_new_item'       => "Add New $singular",
               'edit_item'          => "Edit $singular",
               'new_item'           => "New $singular",
               'view_item'          => "View $singular",
               'view_items'         => "View $plural",
               'search_items'       => "Search $plural",
               'not_found'          => "No $plural found",
               'not_found_in_trash' => "No $plural found in Trash",
               'all_items'          => "All $plural",
           ],
           'public' => !empty($pt['public']),
           'show_ui' => !empty($pt['show_ui']),
           'show_in_menu' => !empty($pt['show_in_menu']),
           'show_in_admin_bar' => !empty($pt['show_in_admin_bar']),
           'show_in_nav_menus' => !empty($pt['show_in_nav_menus']),
           'can_export' => !empty($pt['can_export']),
           'capability_type' => $pt['capability_type'] ?: 'post',
           'map_meta_cap' => !empty($pt['map_meta_cap']),
           'hierarchical' => !empty($pt['hierarchical']),
           'rewrite' => !empty($pt['rewrite']),
           'query_var' => $pt['query_var'],
           'menu_position' => $pt['menu_position'] !== '' ? intval($pt['menu_position']) : null,
           'menu_icon' => $pt['menu_icon'],
           'supports' => $pt['supports'],
           'taxonomies' => (!empty($pt['taxonomies']) && is_array($pt['taxonomies'])) ? $pt['taxonomies'] : [], // Set after the registration
           'show_in_rest' => !empty($pt['show_in_rest']),
           'rest_base' => $pt['rest_base'],
           'rest_controller_class' => $pt['rest_controller_class'],
           'has_archive' => $pt['has_archive'],
           'template' => $pt['template'],
           'template_lock' => $pt['template_lock'],
           'exclude_from_search' => !empty($pt['exclude_from_search']),
           'publicly_queryable' => !empty($pt['publicly_queryable']),
           'delete_with_user' => !empty($pt['delete_with_user']),
           'description' => $pt['description'],
       ]);

       // Register ACF fields
       if (in_array('custom-fields', $pt['supports'])
            && !empty($pt['custom_fields'])) {
           $acf_fields = [];

           foreach ($pt['custom_fields'] as $i => $field) {
               $acf_fields[] = [
                   'key' => 'field_' . $pt['slug'] . '_' . $i,
                   'label' => $field['label'],
                   'name' => $field['name'],
                   'type' => $field['type'],
                   'instructions' => $field['instructions'] ?? '',
                   // optionally: required, wrapper, etc.
               ];
           }

           acf_add_local_field_group([
               'key' => 'group_' . $pt['slug'] . '_fields',
               'title' => ucfirst($pt['slug']) . ' Meta Fields',
               'fields' => $acf_fields,
               'location' => [
                   [
                       [
                           'param' => 'post_type',
                           'operator' => '==',
                           'value' => $pt['slug'],
                       ],
                   ],
               ],
           ]);
       }

       // Add Polylang support (if enabled)
       // TODO: check the multilingual field for true/false!
       if (AP_CPT_BUILDER_POLYLANG_ACTIVE) {
           do_action('pll_register_post_type', $slug);
       }
   }
}