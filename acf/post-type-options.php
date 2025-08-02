<?php

add_filter('acf/load_field/key=field_ap_taxonomies', function ($field) {
    $core_taxonomies = get_taxonomies(['_builtin' => true], 'objects');

    $choices = [];
    foreach ($core_taxonomies as $taxonomy) {
        if (in_array($taxonomy->name, ['category', 'post_tag'])) {
            $choices[$taxonomy->name] = $taxonomy->label;
        }
    }

    $field['choices'] = $choices;

    return $field;
});

add_action('acf/init', function() {
    // Set the default layout for the options page columns layout
    add_filter('get_user_option_screen_layout_toplevel_page_ap-cpt-builder-post-types', function () {
        return 1; // 1-column layout
    });

    // Register options page: Post types
    acf_add_local_field_group([
        'key' => 'group_ap_cpt_builder',
        'title' => 'Custom Post Type Definitions',
        'fields' => [
            [
                'key' => 'field_ap_cpt_repeater',
                'label' => 'Post Types',
                'name' => 'ap_cpt_post_types',
                'type' => 'repeater',
                'button_label' => 'Add Post Type',
                'layout' => 'block',
                'collapsed' => 'field_ap_singular',
                'sub_fields' => [

                    // Tab: General
                    [
                        'key' => 'tab_general',
                        'label' => 'General',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_slug',
                        'label' => 'Slug',
                        'name' => 'slug',
                        'type' => 'text',
                        'instructions' => 'Lowercase, no spaces (e.g. "portfolio"). This is also used as the default singular label of the post type.',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_ap_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'instructions' => '',
                    ],
                    [
                        'key' => 'field_ap_placeholder_image',
                        'label' => 'Placeholder Image',
                        'name' => 'placeholder_image',
                        'type' => 'image',
                        'instructions' => 'This will be used in post showcases if a featured image is not set.',
                        'preview_size' => 'medium',
                    ],
                    [
                        'key' => 'field_ap_multilingual',
                        'label' => 'Multilingual',
                        'name' => 'multilingual',
                        'type' => 'true_false',
                        'instructions' => 'Add Polylang multilinguality to the post type, meaning that the posts are restricted for the language context they are created onto.',
                        'ui' => 1,
                        'readonly' => AP_CPT_BUILDER_POLYLANG_ACTIVE ? 0 : 1,
                        'default_value' => AP_CPT_BUILDER_POLYLANG_ACTIVE ? 1 : 0,
                    ],
                    [
                        'key' => 'field_ap_taxonomies',
                        'label' => 'Taxonomies',
                        'name' => 'taxonomies',
                        'type' => 'checkbox',
                        'instructions' => 'Assign Wordpress default taxonomies to the post type.',
                        'choices' => [], // Dynamically populated with a hook.
                        'layout' => 'vertical',
                    ],
                    [
                        'key' => 'field_ap_public',
                        'label' => 'Public',
                        'name' => 'public',
                        'type' => 'true_false',
                        'instructions' => 'Visibility of the post type in the REST API.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_exclude_from_search',
                        'label' => 'Exclude from Search',
                        'name' => 'exclude_from_search',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is included in search results. Defaults to the opposite of "Public".',
                        'required' => 0,
                        'default_value' => 0,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_publicly_queryable',
                        'label' => 'Publicly Queryable',
                        'name' => 'publicly_queryable',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is publicly queryable. Defaults to "Public"s value.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_show_ui',
                        'label' => 'Show UI',
                        'name' => 'show_ui',
                        'type' => 'true_false',
                        'instructions' => 'Show in WP dashboard UI. Defaults to "Public"s value.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_show_in_menu',
                        'label' => 'Show In Menu',
                        'name' => 'show_in_menu',
                        'type' => 'true_false',
                        'instructions' => 'Show in WP dashboard side menu. Defaults to "Public"s value.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_show_in_admin_bar',
                        'label' => 'Show In Admin Bar',
                        'name' => 'show_in_admin_bar',
                        'type' => 'true_false',
                        'instructions' => 'Show in admin bar. Defaults to "Show UI"s value.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_show_in_nav_menus',
                        'label' => 'Show In Nav Menus',
                        'name' => 'show_in_nav_menus',
                        'type' => 'true_false',
                        'instructions' => 'Whether to show the post type in nav menus. Defaults to "Public"s value.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_can_export',
                        'label' => 'Can export',
                        'name' => 'can_export',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is exportable from the Tools > Export page.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_delete_with_user',
                        'label' => 'Delete With User',
                        'name' => 'delete_with_user',
                        'type' => 'true_false',
                        'instructions' => 'Whether to delete posts of this post type when the author is removed.',
                        'required' => 0,
                        'default_value' => 0,
                        'ui' => 1,
                    ],

                    // Tab: Labels
                    [
                        'key' => 'tab_labels',
                        'label' => 'Labels',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_singular',
                        'label' => 'Singular Label',
                        'name' => 'singular_label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_ap_plural',
                        'label' => 'Plural Label',
                        'name' => 'plural_label',
                        'type' => 'text',
                        'required' => 1,
                    ],

                    // Tab: Behavior and Features
                    [
                        'key' => 'tab_features',
                        'label' => 'Features',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_hierarchical',
                        'label' => 'Hierarchical',
                        'name' => 'hierarchical',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is hierarchical. Defaults to false.',
                        'required' => 0,
                        'default_value' => 0,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_supports',
                        'label' => 'Supports',
                        'name' => 'supports',
                        'type' => 'checkbox',
                        'required' => 0,
                        'choices' => [
                            'title' => 'Title',
                            'editor' => 'Editor',
                            'author' => 'Author',
                            'thumbnail' => 'Featured Image',
                            'excerpt' => 'Excerpt',
                            'trackbacks' => 'Trackbacks',
                            'custom-fields' => 'Custom Fields',
                            'comments' => 'Comments',
                            'revisions' => 'Revisions',
                            'page-attributes' => 'Attributes',
                            'post-formats'  => 'Post Formats',
                        ],
                        'default_value' => ['title', 'editor', 'thumbnail', 'custom-fields', 'excerpt'],
                    ],
                    [
                        'key' => 'field_ap_template',
                        'label' => 'Template',
                        'name' => 'template',
                        'type' => 'text',
                        'required' => 0,
                        'instructions' => 'Set a block template for the post type. The template itself should be defined inside your theme.',
                        'readonly' => 1,
                    ],
                    [
                        'key' => 'field_ap_template_lock',
                        'label' => 'Template Lock',
                        'name' => 'template_lock',
                        'type' => 'checkbox',
                        'required' => 0,
                        'instructions' => 'Whether to lock the block template, meaning that content from the template cannot be removed or re-arranged.',
                        'choices' => [
                            0 => 'Lock all',
                            1 => 'No lock',
                            'insert' => 'Lock inserting',
                        ],
                        'default_value' => 1,
                        'readonly' => 1,
                    ],

                    // Tab: Admin UI
                    [
                        'key' => 'tab_admin_ui',
                        'label' => 'Admin UI',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_menu_position',
                        'label' => 'Menu Position',
                        'name' => 'menu_position',
                        'type' => 'number',
                        'instructions' => 'Dashboard menu position of the post type. ',
                        'required' => 0,
                        'min' => 5,
                        'max' => 100,
                        'default_value' => null,
                    ],
                    [
                        'key' => 'field_ap_menu_icon',
                        'label' => 'Menu Icon',
                        'name' => 'menu_icon',
                        'type' => 'text',
                        'required' => 0,
                        'instructions' => 'The icon for the post type. Defaults to the default "posts" icon (dashicons-admin-post). For the list of the valid icons, visit https://developer.wordpress.org/resource/dashicons/',
                        'default_value' => 'dashicons-admin-post'
                    ],

                    // Tab: Visibility & REST
                    [
                        'key' => 'tab_visibility',
                        'label' => 'REST API',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_show_in_rest',
                        'label' => 'Show In Rest',
                        'name' => 'show_in_rest',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is shown in the REST API. This also enables the Gutenberg block editor for the post type.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_rest_advanced_caution',
                        'label' => '',
                        'name' => 'rest_advanced_caution',
                        'type' => 'message',
                        'message' => '<strong>Important note:</strong> These settings are intended for advanced users only. Proceed with caution.',
                        'esc_html' => 0,
                        'new_lines' => '',
                        'wrapper' => [
                            'class' => 'acf-highlight-warning',
                        ],
                    ],
                    [
                        'key' => 'field_ap_rest_base',
                        'label' => 'REST Base',
                        'name' => 'rest_base',
                        'type' => 'text',
                        'required' => 0,
                        'instructions' => 'The REST API base to use for the REST API. Defaults to the post types slug.',
                    ],
                    [
                        'key' => 'field_ap_rest_controller_class',
                        'label' => 'REST Controller Class',
                        'name' => 'rest_controller_class',
                        'type' => 'text',
                        'required' => 0,
                        'instructions' => 'Custom REST controller class for the post type.',
                        'default_value' => 'WP_REST_Posts_Controller',
                    ],

                    // Tab: Permalinks
                    [
                        'key' => 'tab_permalinks',
                        'label' => 'Permalinks',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_has_archive',
                        'label' => 'Has Archive',
                        'name' => 'has_archive',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is archived. Defaults to false.',
                        'required' => 0,
                        'default_value' => 0,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_rewrite',
                        'label' => 'Rewrite',
                        'name' => 'rewrite',
                        'type' => 'true_false',
                        'instructions' => 'Whether the post type is rewrite. Defaults to true.',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_ap_query_var',
                        'label' => 'Query Var',
                        'name' => 'query_var',
                        'type' => 'text',
                        'required' => 0,
                        'instructions' => 'The query var for the post type. Defaults to the post types slug.',
                    ],

                    // Tab: Capabilities
                    [
                        'key' => 'tab_capabilities',
                        'label' => 'Capabilities',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_capability_type',
                        'label' => 'Capability Type',
                        'name' => 'capability_type',
                        'type' => 'select',
                        'required' => 0,
                        'choices' => [
                            'post',
                            'page',
                            # ... add more if necessary
                        ],
                        'instructions' => 'Sets certain rules (capabilities) for the post type.',
                        'default_value' => 'post',
                    ],
                    [
                        'key' => 'field_ap_map_meta_cap',
                        'label' => 'Map Meta Capability',
                        'name' => 'map_meta_cap',
                        'type' => 'true_false',
                        'required' => 0,
                        'default_value' => 1,
                        'ui' => 1,
                    ],

                    // Tab: Custom fields
                    [
                        'key' => 'tab_custom_fields',
                        'label' => 'Custom fields',
                        'type' => 'tab',
                        'placement' => 'top',
                    ],
                    [
                        'key' => 'field_ap_cf_caution',
                        'label' => '',
                        'name' => 'cf_caution',
                        'type' => 'message',
                        'message' => '<strong>Note:</strong> These fields will be available in each of this post type\'s post\'s meta section.',
                        'esc_html' => 0,
                        'new_lines' => '',
                        'wrapper' => [
                            'class' => 'acf-highlight-warning',
                        ],
                    ],
                    [
                        'key' => 'field_ap_custom_fields',
                        'label' => 'Custom Fields',
                        'name' => 'custom_fields',
                        'type' => 'repeater',
                        'layout' => 'block',
                        'collapsed' => 'field_ap_custom_field_label',
                        'button_label' => 'Add Custom Field',
                        'sub_fields' => [
                            [
                                'key' => 'field_ap_custom_field_name',
                                'label' => 'Field Name',
                                'name' => 'name',
                                'type' => 'text',
                                'required' => 1,
                            ],
                            [
                                'key' => 'field_ap_custom_field_label',
                                'label' => 'Field Label',
                                'name' => 'label',
                                'type' => 'text',
                                'required' => 1,
                            ],
                            [
                                'key' => 'field_ap_custom_field_type',
                                'label' => 'Field Type',
                                'name' => 'type',
                                'type' => 'select',
                                'required' => 1,
                                'choices' => [
                                    'text' => 'Text',
                                    'textarea' => 'Textarea',
                                    'number' => 'Number',
                                    'email' => 'Email',
                                    'url' => 'URL',
                                    'select' => 'Select',
                                    'checkbox' => 'Checkbox',
                                    'radio' => 'Radio Button',
                                    'true_false' => 'True / False',
                                    'image' => 'Image',
                                    'file' => 'File',
                                    'gallery' => 'Gallery',
                                    'date_picker' => 'Date Picker',
                                    'time_picker' => 'Time Picker',
                                    'color_picker' => 'Color Picker',
                                    'post_object' => 'Post Object',
                                    'taxonomy' => 'Taxonomy',
                                    'user' => 'User',
                                    'repeater' => 'Repeater',
                                    'flexible_content' => 'Flexible Content',
                                    'clone' => 'Clone',
                                ],
                                'allow_null' => 0,
                                'ui' => 1,
                            ],
                            [
                                'key' => 'field_ap_custom_field_required',
                                'label' => 'Required field',
                                'name' => 'required',
                                'type' => 'true_false',
                                'required' => 0,
                                'ui' => 1,
                            ],
                            [
                                'key' => 'field_ap_custom_field_instructions',
                                'label' => 'Instructions',
                                'name' => 'instructions',
                                'type' => 'text',
                            ],
                        ],
                    ],
                ]
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'ap-cpt-builder-post-types'
                ]
            ]
        ]
    ]);
});