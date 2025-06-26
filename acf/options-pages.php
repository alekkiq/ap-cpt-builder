<?php
/**
 * Registers the core ACF options page for the CPT creation.
 *
 * @since 1.0.0
 */

add_action('acf/init', function () {
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => 'CPT Builder',
            'menu_title' => 'CPT Builder',
            'menu_slug'  => 'ap-cpt-builder',
            'capability' => 'manage_options',
            'redirect'   => true,  // Redirects to first child page automatically
        ]);

        // 2. Add CPT subpage
        acf_add_options_sub_page([
            'page_title'  => 'Post Types',
            'menu_title'  => 'Post Types',
            'parent_slug' => 'ap-cpt-builder',
            'menu_slug'   => 'ap-cpt-builder-post-types',
            'capability'  => 'manage_options',
        ]);

        // 3. Add Taxonomies subpage
        acf_add_options_sub_page([
            'page_title'  => 'Taxonomies',
            'menu_title'  => 'Taxonomies',
            'parent_slug' => 'ap-cpt-builder',
            'menu_slug'   => 'ap-cpt-builder-taxonomies',
            'capability'  => 'manage_options',
        ]);
    }
});

add_action('admin_notices', function () {
    $screen = get_current_screen();

    if (!is_object($screen)
        || ($screen->id !== 'toplevel_page_ap-cpt-builder-post-types'
        && $screen->id !== 'cpt-builder_page_ap-cpt-builder-taxonomies')) {
        return;
    }

    echo '<div class="notice notice-warning is-dismissible">';
    echo '<p><strong>IMPORTANT:</strong> Be sure to save your changes and/or new insertions using the <strong>Update</strong> button located in the <strong>Publish</strong> box!</p>';
    echo '</div>';
});

// Import the singular options page registration files
require_once 'post-type-options.php';
require_once 'taxonomy-options.php';