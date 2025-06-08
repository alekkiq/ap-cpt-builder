<?php
/**
 * Handles the registration of the custom post types created on the ACF options page.
 *
 * @since 1.0.0
 */

add_action('init', function () {
   if (!function_exists('get_field')) {
       return;
   }

   $post_types = get_field('ap_cpt_post_types', 'option');

   if (!$post_types || !is_array($post_types)) {
       return;
   }

   foreach ($post_types as $pt) {
       // Required fields
       $slug           = sanitize_title($pt['slug']);
       $singular       = $pt['singular_label'] ?? ucfirst($slug);
       $plural         = $pt['plural_label'] ?? $singular . 's';

       // Optional fields (add new fields here!)
       $has_archive    = !empty($pt['has_archive']);
       $supports       = $pt['supports'] ?? ['title', 'editor', 'custom-fields'];
       $menu_icon      = $pt['menu_icon'] ?? 'dashicons-admin-post';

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
           // Whether post type is publicly queryable and visible in UI
           'public' => true,

           // Whether post type is shown in admin UI
           'show_ui' => true,

           // Whether post type is included in admin menus
           'show_in_menu' => true,

           // Where to show the post type in the admin menu (true, false, or menu slug)
           // 'show_in_menu' => 'edit.php?post_type=page',

           // Whether post type is shown in admin bar
           'show_in_admin_bar' => true,

           // Whether post type is included in navigation menus
           'show_in_nav_menus' => true,

           // Whether post type supports export via Tools > Export
           'can_export' => true,

           // Capability type ('post', 'page', or custom)
           'capability_type' => 'post',

           // Array or string for capabilities (override capability_type)
           // 'capabilities' => [
           //     'edit_post' => 'edit_custom_post',
           //     'read_post' => 'read_custom_post',
           //     'delete_post' => 'delete_custom_post',
           //     'edit_posts' => 'edit_custom_posts',
           //     'edit_others_posts' => 'edit_others_custom_posts',
           //     'publish_posts' => 'publish_custom_posts',
           //     'read_private_posts' => 'read_private_custom_posts',
           // ],

           // Map meta capabilities automatically (default true)
           'map_meta_cap' => true,

           // Whether post type is hierarchical (like pages)
           'hierarchical' => false,

           // Rewrite rules for permalinks (true, false, or array)
           'rewrite' => true,
           // Example:
           // 'rewrite' => [
           //     'slug' => 'custom-slug',
           //     'with_front' => true,
           //     'feeds' => true,
           //     'pages' => true,
           //     'ep_mask' => EP_PERMALINK,
           // ],

           // Query var for WP_Query (true, false, or string)
           'query_var' => true,

           // The menu position in admin sidebar (integer or null)
           // Positions: 5 (below Posts), 10 (below Media), 20 (below Pages), etc.
           'menu_position' => null,

           // Dashicon icon class for the post type menu
           // Example: 'dashicons-admin-post', 'dashicons-format-video'
           'menu_icon' => $menu_icon,

           // Supported features (title, editor, author, thumbnail, excerpt, comments, revisions, custom-fields, page-attributes, trackbacks)
           'supports' => $supports,

           // Taxonomies associated with this post type (array of slugs)
           'taxonomies' => [],

           // Whether to show post type in REST API / Gutenberg editor
           'show_in_rest' => true,

           // REST API base route
           // 'rest_base' => 'your_post_type',

           // REST controller class name
           // 'rest_controller_class' => 'WP_REST_Posts_Controller',

           // Whether the post type should have archive pages (bool or string slug)
           'has_archive' => $has_archive,

           // Template for new posts of this type (array of blocks)
           // 'template' => [
           //     ['core/paragraph', ['placeholder' => 'Add your content here...']],
           // ],

           // Whether the template is locked (true/false/'insert')
           'template_lock' => false,

           // Menu icon URL (alternative to dashicons)
           // 'menu_icon' => 'https://example.com/icon.png',

           // Whether post type can be exported via XML (default true)
           'exclude_from_search' => false,

           // Whether posts of this type can be searched
           'publicly_queryable' => true,

           // Whether posts can be deleted via trash
           'delete_with_user' => false,

           // Whether post type supports page attributes (menu order, parent)
           // Usually included in 'supports' => ['page-attributes']

           // Custom capabilities for the post type
           // If you want fine-grained control over permissions

           // Label for archive page
           // 'archive_label' => 'Your Archive',

           // Description for the post type
           'description' => '',
       ]);

       // Register ACF fields
       if (in_array('custom-fields', $supports)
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
       if (function_exists('pll_register_post_type')) {
           do_action('pll_register_post_type', $slug);
       }
   }
});