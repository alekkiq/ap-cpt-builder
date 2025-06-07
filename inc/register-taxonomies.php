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
    $registered_cpts = [];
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
            'hierarchical' => $hierarchical,
            'public' => true,
            'show_ui' => true,
            'show_admin_column' => true,
            'show_in_rest' => true, // Gutenberg support
        ]);

        // Register with Polylang
        if (function_exists('pll_register_taxonomy')) {
            do_action('pll_register_taxonomy', $slug);
        }
    }
});