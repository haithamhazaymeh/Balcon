<?php

return  array(
    'title'      => esc_html__('Category Page Settings', 'sawmall'),
    'id'         => 'category_setting',
    'desc'       => '',
    'subsection' => true,
    'fields'     => array(
        array(
            'id'      => 'category_source_type',
            'type'    => 'button_set',
            'title'   => esc_html__('Category Source Type', 'sawmall'),
            'options' => array(
                'd' => esc_html__('Default', 'sawmall'),
                'e' => esc_html__('Elementor', 'sawmall'),
            ),
            'default' => 'd',
        ),
        array(
            'id'       => 'category_elementor_template',
            'type'     => 'select',
            'title'    => __('Template', 'sawmall'),
            'data'     => 'posts',
            'args'     => [
                'post_type' => [ 'elementor_library' ],
                'posts_per_page'=> -1,
            ],
            'required' => [ 'category_source_type', '=', 'e' ],
        ),

        array(
            'id'       => 'category_default_st',
            'type'     => 'section',
            'title'    => esc_html__('Category Default', 'sawmall'),
            'indent'   => true,
            'required' => [ 'category_source_type', '=', 'd' ],
        ),
        array(
            'id'      => 'category_page_banner',
            'type'    => 'switch',
            'title'   => esc_html__('Show Banner', 'sawmall'),
            'desc'    => esc_html__('Enable to show banner on blog', 'sawmall'),
            'default' => true,
        ),
        array(
            'id'       => 'category_banner_title',
            'type'     => 'text',
            'title'    => esc_html__('Banner Section Title', 'sawmall'),
            'desc'     => esc_html__('Enter the title to show in banner section', 'sawmall'),
            'required' => array( 'category_page_banner', '=', true ),
        ),
        array(
            'id'       => 'category_page_background',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Background Image', 'sawmall'),
            'desc'     => esc_html__('Insert background image for banner', 'sawmall'),
            'default'  => array(
                'url' => SAWMALL_URI . 'assets/images/background/12.jpg',
            ),
            'required' => array( 'category_page_banner', '=', true ),
        ),

        array(
            'id'       => 'category_sidebar_layout',
            'type'     => 'image_select',
            'title'    => esc_html__('Layout', 'sawmall'),
            'subtitle' => esc_html__('Select main content and sidebar alignment.', 'sawmall'),
            'options'  => array(

                'left'  => array(
                    'alt' => esc_html__('2 Column Left', 'sawmall'),
                    'img' => get_template_directory_uri() . '/assets/images/redux/2cl.png',
                ),
                'full'  => array(
                    'alt' => esc_html__('1 Column', 'sawmall'),
                    'img' => get_template_directory_uri() . '/assets/images/redux/1col.png',
                ),
                'right' => array(
                    'alt' => esc_html__('2 Column Right', 'sawmall'),
                    'img' => get_template_directory_uri() . '/assets/images/redux/2cr.png',
                ),
            ),

            'default' => 'right',
        ),

        array(
            'id'       => 'category_page_sidebar',
            'type'     => 'select',
            'title'    => esc_html__('Sidebar', 'sawmall'),
            'desc'     => esc_html__('Select sidebar to show at blog listing page', 'sawmall'),
            'required' => array(
                array( 'category_sidebar_layout', '=', array( 'left', 'right' ) ),
            ),
            'options'  => sawmall_get_sidebars(),
        ),
        array(
            'id'       => 'category_default_ed',
            'type'     => 'section',
            'indent'   => false,
            'required' => [ 'category_source_type', '=', 'd' ],
        ),
    ),
);
