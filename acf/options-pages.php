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
            'redirect'   => true,  // Important: Redirects to first child page automatically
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

if (function_exists('acf_add_local_field_group')) {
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
                'sub_fields' => [
                    [
                        'key' => 'field_ap_slug',
                        'label' => 'Slug',
                        'name' => 'slug',
                        'type' => 'text',
                        'instructions' => 'Lowercase, no spaces (e.g. "portfolio")',
                        'required' => 1,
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
                    [
                        'key' => 'field_ap_has_archive',
                        'label' => 'Has Archive',
                        'name' => 'has_archive',
                        'type' => 'true_false',
                        'ui' => 1,
                        'default_value' => 1,
                    ],
                    [
                        'key' => 'field_ap_supports',
                        'label' => 'Supports',
                        'name' => 'supports',
                        'type' => 'checkbox',
                        'choices' => [
                            'title' => 'Title',
                            'editor' => 'Editor',
                            'thumbnail' => 'Featured Image',
                            'excerpt' => 'Excerpt',
                            'custom-fields' => 'Custom Fields',
                        ],
                        'default_value' => ['title', 'editor'],
                        'layout' => 'vertical',
                    ],
                    [
                        'key' => 'field_ap_icon',
                        'label' => 'Menu Icon (Dashicons)',
                        'name' => 'menu_icon',
                        'type' => 'text',
                        'default_value' => 'dashicons-admin-post',
                        'instructions' => 'Use Dashicons slug (e.g. dashicons-portfolio)',
                    ],
                    [
                        'key' => 'field_custom_fields',
                        'label' => 'Custom Fields',
                        'name' => 'custom_fields',
                        'type' => 'repeater',
                        'layout' => 'row',
                        'instructions' => '<strong>Note:</strong> These fields will be available in each of this post type\'s post\'s meta section.',
                        'sub_fields' => [
                            [
                                'key' => 'field_custom_field_name',
                                'label' => 'Field Name',
                                'name' => 'name',
                                'type' => 'text',
                                'required' => 1,
                            ],
                            [
                                'key' => 'field_custom_field_label',
                                'label' => 'Label',
                                'name' => 'label',
                                'type' => 'text',
                                'required' => 1,
                            ],
                            [
                                'key' => 'field_custom_field_type',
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
                                'key' => 'field_custom_field_instructions',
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

    // Taxonomies
    acf_add_local_field_group([
        'key' => 'group_ap_cpt_builder_taxonomies',
        'title' => 'Taxonomies',
        'fields' => [
            [
                'key' => 'ap_cpt_taxonomies',
                'label' => 'Taxonomies',
                'name' => 'taxonomies',
                'type' => 'repeater',
                'instructions' => 'Define custom taxonomies and assign them to post types',
                'collapsed' => 'field_taxonomy_slug',
                'min' => 0,
                'max' => 0,
                'layout' => 'table',
                'button_label' => 'Add Taxonomy',
                'sub_fields' => [
                    [
                        'key' => 'field_taxonomy_slug',
                        'label' => 'Taxonomy Slug',
                        'name' => 'slug',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_taxonomy_singular_label',
                        'label' => 'Singular Label',
                        'name' => 'singular_label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_taxonomy_plural_label',
                        'label' => 'Plural Label',
                        'name' => 'plural_label',
                        'type' => 'text',
                        'required' => 1,
                    ],
                    [
                        'key' => 'field_taxonomy_hierarchical',
                        'label' => 'Hierarchical',
                        'name' => 'hierarchical',
                        'type' => 'true_false',
                        'ui' => 1,
                    ],
                    [
                        'key' => 'field_taxonomy_post_types',
                        'label' => 'Assign to Post Types',
                        'name' => 'post_types',
                        'type' => 'checkbox',
                        'choices' => [], // populated dynamically via filter
                        'required' => 1,
                        'layout' => 'vertical',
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
}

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