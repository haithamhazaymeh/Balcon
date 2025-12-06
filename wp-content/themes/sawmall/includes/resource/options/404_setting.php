<?php

return array(
    'title'      => esc_html__('404 Page Settings', 'sawmall'),
    'id'         => '404_setting',
    'desc'       => '',
    'subsection' => true,
    'fields'     => array(
        array(
            'id'      => '404_source_type',
            'type'    => 'button_set',
            'title'   => esc_html__('404 Source Type', 'sawmall'),
            'options' => array(
                'd' => esc_html__('Default', 'sawmall'),
                'e' => esc_html__('Elementor', 'sawmall'),
            ),
            'default' => 'd',
        ),
        array(
            'id'       => '404_elementor_template',
            'type'     => 'select',
            'title'    => __('Template', 'sawmall'),
            'data'     => 'posts',
            'args'     => [
                'post_type' => [ 'elementor_library' ],
            ],
            'required' => [ '404_source_type', '=', 'e' ],
        ),
        array(
            'id'       => '404_default_st',
            'type'     => 'section',
            'title'    => esc_html__('404 Default', 'sawmall'),
            'indent'   => true,
            'required' => [ '404_source_type', '=', 'd' ],
        ),
        array(
            'id'       => 'error_page_image',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Error Page BG Image', 'sawmall'),
            'desc'     => esc_html__('Insert Error Page BG image Url', 'sawmall'),
            'default'  => '',
            'required' => array( '404_page_banner', '=', true ),
        ),
		array(
            'id'    => 'error_page_title',
            'type'  => 'text',
            'title' => esc_html__('404 Page Title', 'sawmall'),
            'desc'  => esc_html__('Enter 404 page Title that you want to show.', 'sawmall'),
		),
		array(
            'id'    => 'error_page_tagline',
            'type'  => 'text',
            'title' => esc_html__('404 Page Tag Line', 'sawmall'),
            'desc'  => esc_html__('Enter 404 page Tag Line that you want to show.', 'sawmall'),
		),
        array(
            'id'    => '404-page-text',
            'type'  => 'textarea',
            'title' => esc_html__('404 Page Description', 'sawmall'),
            'desc'  => esc_html__('Enter 404 page description that you want to show.', 'sawmall'),
		),
        array(
            'id'    => 'back_home_btn',
            'type'  => 'switch',
            'title' => esc_html__('Show Button', 'sawmall'),
            'desc'  => esc_html__('Enable to show back to home button.', 'sawmall'),
            'default'  => true,
        ),
        array(
            'id'       => 'back_home_btn_label',
            'type'     => 'text',
            'title'    => esc_html__('Button Label', 'sawmall'),
            'desc'     => esc_html__('Enter back to home button label that you want to show.', 'sawmall'),
            'default'  => esc_html__('Go To Home Page', 'sawmall'),
            'required' => array( 'back_home_btn', '=', true ),
        ),
		array(
            'id'     => '404_post_settings_end',
            'type'   => 'section',
            'indent' => false,
        ),

    ),
);
