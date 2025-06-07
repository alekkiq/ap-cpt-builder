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
       $supports       = $pt['supports'] ?? ['title', 'editor'];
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
           'public'             => true,
           'has_archive'        => $has_archive,
           'menu_icon'          => $menu_icon,
           'supports'           => $supports,
           'show_in_rest'       => true, // Enable block editor and REST
       ]);

       // Add Polylang support (if enabled)
       if (function_exists('pll_register_post_type')) {
           do_action('pll_register_post_type', $slug);
       }
   }
});