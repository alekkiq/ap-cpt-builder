<?php
/**
 * Plugin Name:     AP CPT Builder
 * Description:     Rapidly define custom post types and attach fields via ACF options pages.
 * Version:         1.0.0
 * Author:          Aleksi Putkonen
 * Text Domain:     ap-cpt-builder
 * Domain Path:     /languages
 */

// Early bail-outs
if ( ! defined( 'ABSPATH')) {
    exit;
}

// Check if ACF is active
add_action('plugins_loaded', function () {
    if (!function_exists('acf_add_options_page')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p>';
            echo esc_html__('AP CPT Builder requires Advanced Custom Fields to be installed and active.', 'ap-cpt-builder');
            echo '</p></div>';
        });
        exit;
    }
});

// Define plugin constants
define('AP_CPT_BUILDER_PATH', plugin_dir_path(__FILE__));
define('AP_CPT_BUILDER_URL', plugin_dir_url(__FILE__));


// Autoload includes (if using a PSR-4 autoloader or manual includes)
require_once AP_CPT_BUILDER_PATH . 'inc/register-post-types.php';
require_once AP_CPT_BUILDER_PATH . 'inc/register-taxonomies.php';
require_once AP_CPT_BUILDER_PATH . 'inc/register-meta-fields.php';
require_once AP_CPT_BUILDER_PATH . 'inc/register-block-templates.php';
require_once AP_CPT_BUILDER_PATH . 'acf/options-pages.php';

// Set the default layout for the options page columns layout
add_filter('get_user_option_screen_layout_toplevel_page_ap-cpt-builder', function () {
    return 1; // 1-column layout
});

// Re-locate the submit / save box to the bottom of the page
add_filter('get_user_option_meta-box-order_toplevel_page_ap-cpt-builder', function ($order) {
    return [
        'normal' => 'acf-group_ap_cpt_builder',  // ID of your ACF field group
        'side'   => 'submitdiv',
    ];
});

// Flush rewrite rules on activation/deactivation
function ap_cpt_builder_activate() {
    do_action('ap_cpt_builder_register_post_types');
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'ap_cpt_builder_activate');

function ap_cpt_builder_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'ap_cpt_builder_deactivate');