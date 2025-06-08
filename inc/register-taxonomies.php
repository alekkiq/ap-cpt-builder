<?php
/**
 * Handles the registration of custom taxonomies created on the ACF options page.
 *
 * @since 1.0.0
 */

// Populate the Taxonomy field with correct post types
add_filter('acf/load_field/name=post_types', function($field) {
    if (!function_exists('get_field')) {
        return $field;
    }

    $post_types = get_field('ap_cpt_post_types', 'option') ?: [];

    // Default post types included
    $choices = [
        'post' => 'Post',
        'page' => 'Page',
        'attachment' => 'Attachment',
    ];
    foreach ($post_types as $pt) {
        $slug = sanitize_title($pt['slug']);
        $label = $pt['singular_label'] ?? ucfirst($slug);
        $choices[$slug] = $label;
    }

    asort($choices);

    $field['choices'] = $choices;

    return $field;
});

add_action('init', function () {
    if (!function_exists('get_field')) {
        return;
    }

    $taxonomies = get_field('ap_cpt_taxonomies', 'option');
    $post_types = get_field('ap_cpt_post_types', 'option') ?: [];

    if (!$taxonomies || !is_array($taxonomies)) {
        return;
    }

    // Build array of registered post type slugs for validation
    $registered_cpts = ['post', 'page', 'attachment'];
    foreach ($post_types as $pt) {
        $registered_cpts[] = sanitize_title($pt['slug']);
    }

    foreach ($taxonomies as $tax) {
        $slug = sanitize_title($tax['slug']);
        $singular = $tax['singular_label'] ?? ucfirst($slug);
        $plural = $tax['plural_label'] ?? $singular . 's';
        $hierarchical = !empty($tax['hierarchical']);
        $assigned_post_types = $tax['post_types'] ?? [];

        // Filter assigned post types to only registered CPTs
        $assigned_post_types = array_filter($assigned_post_types, function($pt_slug) use ($registered_cpts) {
            return in_array($pt_slug, $registered_cpts, true);
        });

        if (empty($assigned_post_types)) {
            continue; // No valid post types assigned, skip
        }

        register_taxonomy($slug, $assigned_post_types, [
            // Basic labels — you can pass 'label' or detailed 'labels' array
            // 'label' => 'Taxonomy Name',

            'labels' => [
                'name' => $plural,
                'singular_name' => $singular,
                'search_items' => "Search $plural",
                'all_items' => "All $plural",
                'parent_item' => $hierarchical ? "Parent $singular" : '',
                'parent_item_colon' => $hierarchical ? "Parent $singular:" : '',
                'edit_item' => "Edit $singular",
                'update_item' => "Update $singular",
                'add_new_item' => "Add New $singular",
                'new_item_name' => "New $singular Name",
                'menu_name' => $plural,
            ],

            // Whether taxonomy is publicly queryable and shown in admin UI
            'public' => true,

            // Whether taxonomy is hierarchical (like categories) or flat (like tags)
            'hierarchical' => false,

            // Whether to show taxonomy in the admin UI
            'show_ui' => true,

            // Whether to show in admin menus and where
            // Can be boolean or string (e.g. 'edit.php?post_type=page')
            'show_in_menu' => true,

            // Whether taxonomy terms are available for selection in navigation menus
            'show_in_nav_menus' => true,

            // Whether taxonomy is available in tag clouds
            'show_tagcloud' => true,

            // Whether to display taxonomy columns in post list tables
            'show_admin_column' => false,

            // Whether to include in REST API and Gutenberg editor support
            'show_in_rest' => false,

            // REST API base route for the taxonomy
            // 'rest_base' => 'your_taxonomy',

            // REST API controller class, default is 'WP_REST_Terms_Controller'
            // 'rest_controller_class' => 'WP_REST_Terms_Controller',

            // Controls permalink slug & rewrite rules
            'rewrite' => true,
            // Or more detailed example:
            // 'rewrite' => [
            //     'slug' => 'custom-slug',
            //     'with_front' => true,
            //     'hierarchical' => false,
            //     'ep_mask' => EP_NONE,
            // ],

            // Enables taxonomy query variable, or provide custom query var name
            'query_var' => true,

            // Capability mapping for taxonomy terms (manage, edit, delete, assign)
            // See https://developer.wordpress.org/reference/functions/register_taxonomy/#capabilities
            // 'capabilities' => [
            //     'manage_terms' => 'manage_categories',
            //     'edit_terms' => 'manage_categories',
            //     'delete_terms' => 'manage_categories',
            //     'assign_terms' => 'edit_posts',
            // ],

            // Callback function to render the meta box on post edit screen
            // false to disable meta box
            'meta_box_cb' => null,

            // Whether taxonomy terms can have meta fields (since WP 4.4)
            // This is controlled via separate Term Meta API, not here

            // Default term for taxonomy
            // 'default_term' => null,
            // or array('name' => 'Default Name', 'slug' => 'default-slug', 'description' => '...'),

            // Whether to show the taxonomy in quick edit
            'show_in_quick_edit' => null,

            // Whether to show the taxonomy in the post type’s column table by default
            'show_in_admin_all_list' => true,

            // Whether to show in REST API schema (true|false)
            'show_in_rest_schema' => true,

            // Whether to hide the taxonomy in the admin UI
            'hide_from_ui' => false,

            // Whether the taxonomy can be exported/imported
            'show_in_export' => true,

            // Sort terms in hierarchical taxonomies (affects wp_list_categories())
            'sort' => false,

            // Whether terms can be deleted (for UI)
            'delete_with_user' => false,
        ]);

        // Register with Polylang
        if (function_exists('pll_register_taxonomy')) {
            do_action('pll_register_taxonomy', $slug);
        }
    }
});