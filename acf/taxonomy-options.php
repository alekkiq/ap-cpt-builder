<?php
// Populate the Taxonomy field with correct post types
add_filter('acf/load_field/key=field_ap_taxonomy_post_types', function($field) {
    if (!function_exists('get_field')) {
        return $field;
    }

    $post_types = get_field('ap_cpt_post_types', 'option') ?: [];

    // Default post types included
    $choices = [
        'post' => 'Post',
        'page' => 'Page',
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

add_action('acf/init', function() {
    add_filter('get_user_option_screen_layout_ap-cpt-builder_page_ap-cpt-builder-taxonomies', function () {
        return 1; // 1-column layout
    });

    acf_add_local_field_group([
        'key' => 'group_ap_cpt_builder_taxonomies',
        'title' => 'Taxonomies',
        'fields' => [
            [
                'key' => 'field_ap_taxonomy_repeater',
                'label' => 'Taxonomies',
                'name' => 'ap_cpt_taxonomies',
                'type' => 'repeater',
                'instructions' => 'Define custom taxonomies and assign them to post types.',
                'collapsed' => 'field_ap_taxonomy_slug',
                'layout' => 'block',
                'button_label' => 'Add Taxonomy',
                'sub_fields' => [

                    // Tab: General
                    [
                        'key' => 'field_ap_taxonomy_tab_general',
                        'label' => 'General',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_slug',
                        'label' => 'Slug',
                        'name' => 'slug',
                        'type' => 'text',
                        'instructions' => 'Lowercase, no spaces (e.g. "blogpost"). This is also used as the default singular label of the taxonomy.").',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_singular_label',
                        'label' => 'Singular Label',
                        'name' => 'singular_label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_plural_label',
                        'label' => 'Plural Label',
                        'name' => 'plural_label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_color',
                        'label' => 'Color',
                        'name' => 'color',
                        'type' => 'color_picker',
                        'instructions' => '"Theme" color of the taxonomy. This color is used in eg. post showcases on the taxonomy.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_multilingual',
                        'label' => 'Multilingual',
                        'name' => 'multilingual',
                        'type' => 'true_false',
                        'instructions' => 'Add Polylang multilinguality to the taxonomy, meaning that the taxonomy is restricted for the language context they are created onto.',
                        'ui' => 1,
                        'readonly' => AP_CPT_BUILDER_POLYLANG_ACTIVE ? 0 : 1,
                        'default_value' => AP_CPT_BUILDER_POLYLANG_ACTIVE ? 1 : 0,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_hierarchical',
                        'label' => 'Hierarchical',
                        'name' => 'hierarchical',
                        'type' => 'true_false',
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_sort',
                        'label' => 'Sort',
                        'name' => 'sort',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 0,
                        'instructions' => 'Whether to sort the taxonomy terms.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_delete_with_user',
                        'label' => 'Delete With User',
                        'name' => 'delete_with_user',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 0,
                        'instructions' => 'Whether to delete the taxonomy terms when an user is deleted.',
                    ],

                    // Tab: Assignment
                    [
                        'key' => 'field_ap_taxonomy_tab_assignment',
                        'label' => 'Post type assignment',
                        'type' => 'tab',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_post_types',
                        'label' => 'Assign to Post Types',
                        'name' => 'post_types',
                        'type' => 'checkbox',
                        'choices' => [], // Dynamically populated with a hook.
                        'required' => 1,
                        'layout' => 'vertical',
                    ],

                    // Tab: Settings
                    [
                        'key' => 'field_ap_taxonomy_tab_settings',
                        'label' => 'Settings',
                        'type' => 'tab',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_public',
                        'label' => 'Public',
                        'name' => 'public',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                        'instructions' => 'Visibility of the taxonomy in the REST API.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_publicly_queryable',
                        'label' => 'Publicly queryable',
                        'name' => 'publicly_queryable',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                        'instructions' => 'Visibility of the taxonomy in the REST API.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_ui',
                        'label' => 'Show UI',
                        'name' => 'show_ui',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                        'instructions' => 'Show in WP dashboard UI. Defaults to "Public"s value.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_in_nav_menus',
                        'label' => 'Show in Nav Menus',
                        'name' => 'show_in_nav_menus',
                        'type' => 'true_false',
                        'instructions' => 'Whether to show the taxonomy in nav menus. Defaults to "Public"s value.',
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_tagcloud',
                        'label' => 'Show Tag Cloud',
                        'name' => 'show_tagcloud',
                        'type' => 'true_false',
                        'ui' => 1,
                    ],

                    // Tab: Admin UI
                    [
                        'key' => 'field_ap_taxonomy_tab_admin_ui',
                        'label' => 'Admin UI',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_admin_column',
                        'label' => 'Show Admin Column',
                        'name' => 'show_admin_column',
                        'type' => 'true_false',
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_meta_box_cb',
                        'label' => 'Meta Box Callback',
                        'name' => 'meta_box_cb',
                        'type' => 'text',
                        'instructions' => 'Leave blank for default. Use false to disable.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_in_quick_edit',
                        'label' => 'Show In Quick Edit',
                        'name' => 'show_in_quick_edit',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                        'instructions' => 'Show in post\'s quick edit.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_in_admin_all_list',
                        'label' => 'Show In Admin All List',
                        'name' => 'show_in_admin_all_list',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                        'instructions' => 'Show in post\'s admin list.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_in_export',
                        'label' => 'Show In Export',
                        'name' => 'show_in_export',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                        'instructions' => 'Show in exporting view.',
                    ],

                    // Tab: Permalinks
                    [
                        'key' => 'field_ap_taxonomy_tab_permalinks',
                        'label' => 'Permalinks',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_rewrite',
                        'label' => 'Rewrite',
                        'name' => 'rewrite',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_query_var',
                        'label' => 'Query Var',
                        'name' => 'query_var',
                        'type' => 'text',
                        'default_value' => null,
                    ],

                    // Tab: REST API
                    [
                        'key' => 'field_ap_taxonomy_tab_rest_api',
                        'label' => 'REST API',
                        'type' => 'tab',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_show_in_rest',
                        'label' => 'Show in REST API',
                        'name' => 'show_in_rest',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                    ],
                    [
                        'key' => 'field_ap_taxonomy_rest_advanced_caution',
                        'label' => '',
                        'name' => 'taxonomy_rest_advanced_caution',
                        'type' => 'message',
                        'message' => '<strong>Important note:</strong> These settings are intended for advanced users only. Proceed with caution.',
                        'esc_html' => 0,
                        'new_lines' => '',
                        'wrapper' => [
                            'class' => 'acf-highlight-warning',
                        ],
                    ],
                    [
                        'key' => 'field_ap_taxonomy_rest_base',
                        'label' => 'REST Base',
                        'name' => 'rest_base',
                        'type' => 'text',
                        'instructions' => 'Optional. Defaults to taxonomy slug.',
                    ],
                    [
                        'key' => 'field_ap_taxonomy_rest_controller_class',
                        'label' => 'REST Controller Class',
                        'name' => 'rest_controller_class',
                        'type' => 'text',
                        'required' => 0,
                        'instructions' => 'Custom REST controller class for the taxonomy.',
                        'default_value' => 'WP_REST_Terms_Controller',
                    ],
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'ap-cpt-builder-taxonomies',
                ],
            ],
        ],
    ]);


});