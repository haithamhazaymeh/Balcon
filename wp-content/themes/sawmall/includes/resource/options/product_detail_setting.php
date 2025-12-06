<?php

return array(
    'title'  => esc_html__('Product Detail Page Settings', 'sawmall'),
    'id'     => 'product_detail_setting',
    'desc'   => '',
    'icon'   => 'el el-shopping-cart',
    'fields' => array(
        array(
            'id'      => 'product_detail_page_banner',
            'type'    => 'switch',
            'title'   => esc_html__('Show Banner', 'sawmall'),
            'desc'    => esc_html__('Enable to show banner on product', 'sawmall'),
            'default' => true,
        ),
        array(
            'id'       => 'product_detail_banner_title',
            'type'     => 'text',
            'title'    => esc_html__('Banner Section Title', 'sawmall'),
            'desc'     => esc_html__('Enter the title to show in banner section', 'sawmall'),
            'required' => array( 'product_detail_page_banner', '=', true ),
        ),
        array(
            'id'       => 'product_detail_page_background',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Background Image', 'sawmall'),
            'desc'     => esc_html__('Insert background image for banner', 'sawmall'),
            'default'  => '',
            'required' => array( 'product_detail_page_banner', '=', true ),
        ),

        array(
            'id'       => 'product_detail_sidebar_layout',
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
            'id'       => 'product__detail_page_sidebar',
            'type'     => 'select',
            'title'    => esc_html__('Sidebar', 'sawmall'),
            'desc'     => esc_html__('Select sidebar to show at product listing page', 'sawmall'),
            'required' => array(
                array( 'product_sidebar_layout', '=', array( 'left', 'right' ) ),
            ),
            'options'  => sawmall_get_sidebars(),
        ),
        array(
            'id'       => 'product_detail_ed',
            'type'     => 'section',
            'indent'   => false,
            'required' => [ 'product_source_type', '=', 'z' ],
        ),
    ),
);
