<?php

return array(
    'id'     => 'sawmall_banner_settings',
    'title'  => esc_html__("Sawmall Banner Settings", "konia"),
    'fields' => array(
        array(
            'id'      => 'banner_source_type',
            'type'    => 'button_set',
            'title'   => esc_html__('Banner Source Type', 'sawmall'),
            'options' => array(
                'd' => esc_html__('Default', 'sawmall'),
                'e' => esc_html__('Elementor', 'sawmall'),
            ),
            'default' => '',
        ),
        array(
            'id'       => 'banner_elementor_template',
            'type'     => 'select',
            'title'    => __('Template', 'viral-buzz'),
            'data'     => 'posts',
            'args'     => [
                'post_type' => [ 'elementor_library' ],
                'posts_per_page'=> -1,
            ],
            'required' => [ 'banner_source_type', '=', 'e' ],
        ),
        array(
            'id'       => 'banner_page_banner',
            'type'     => 'switch',
            'title'    => esc_html__('Show Banner', 'sawmall'),
            'default'  => false,
            'required' => [ 'banner_source_type', '=', 'd' ],
        ),
		array(
            'id'       => 'banner_banner_text',
            'type'     => 'text',
            'title'    => esc_html__('Banner Section Text', 'sawmall'),
            'desc'     => esc_html__('Enter the Text to show in banner section', 'sawmall'),
            'required' => array( 'banner_page_banner', '=', true ),
        ),
        array(
            'id'       => 'banner_banner_title',
            'type'     => 'text',
            'title'    => esc_html__('Banner Section Title', 'sawmall'),
            'desc'     => esc_html__('Enter the title to show in banner section', 'sawmall'),
            'required' => array( 'banner_page_banner', '=', true ),
        ),
        array(
            'id'       => 'banner_page_background',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Background Image', 'sawmall'),
            'desc'     => esc_html__('Insert background image for banner', 'sawmall'),
            'default'  => array(
                'url' => SAWMALL_URI . 'assets/images/background/12.jpg',
            ),
            'required' => array( 'banner_page_banner', '=', true ),
       ),
    ),
);
