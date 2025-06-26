<?php
/**
 * Plugin Name:     AP CPT Builder
 * Description:     Rapidly define custom post types and attach fields via ACF options pages. Requires ACF Pro installed and activated.
 * Version:         1.0.0
 * Author:          Aleksi Putkonen
 * Text Domain:     ap-cpt-builder
 * Domain Path:     /languages
 */

if ( ! defined( 'ABSPATH')) exit;

// Don't allow the plugins activation if ACF Pro is not active.
register_activation_hook(__FILE__, 'ap_cpt_builder_activation_check');

function ap_cpt_builder_activation_check() {
    // Check if ACF Pro is active
    if (!defined('ACF_PRO') || !ACF_PRO) {
        deactivate_plugins(plugin_basename(__FILE__));
        wp_die(
            'This plugin requires <strong>ACF Pro</strong> to be installed and activated.',
            'Plugin Dependency Check',
            ['back_link' => true]
        );
    }
}

// Load admin css
add_action('admin_head', function () {
    echo '<style>
        .acf-highlight-warning {
            background: #fff3cd;
            border-left: 4px solid #ffcc00;
            padding: 10px 15px;
            margin-bottom: 15px;
        }
    </style>';
});

// Define plugin constants
if (!defined('AP_CPT_BUILDER_PATH')) {
    define('AP_CPT_BUILDER_PATH', plugin_dir_path(__FILE__));
}
if (!defined('AP_CPT_BUILDER_URL')) {
    define('AP_CPT_BUILDER_URL', plugin_dir_url(__FILE__));
}
if (!defined('AP_CPT_BUILDER_POLYLANG_ACTIVE')) {
    define('AP_CPT_BUILDER_POLYLANG_ACTIVE', function_exists('pll_current_language') || class_exists('Polylang'));
}


// Autoload includes (if using a PSR-4 autoloader or manual includes)
require_once AP_CPT_BUILDER_PATH . 'inc/register-post-types.php';
require_once AP_CPT_BUILDER_PATH . 'inc/register-taxonomies.php';
require_once AP_CPT_BUILDER_PATH . 'inc/register-meta-fields.php';
require_once AP_CPT_BUILDER_PATH . 'inc/register-block-templates.php';
require_once AP_CPT_BUILDER_PATH . 'acf/options-pages.php';

// Flush rewrite rules on activation/deactivation
register_activation_hook(__FILE__, function () {
    do_action('ap_cpt_builder_register_post_types');
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});