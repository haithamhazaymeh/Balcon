<?php

return array(
    'title'      => esc_html__('Footer Setting', 'sawmall'),
    'id'         => 'footer_setting',
    'desc'       => '',
    'subsection' => false,
    'icon'       => 'eicon-footer',
    'fields'     => array(
        array(
            'id'      => 'footer_source_type',
            'type'    => 'button_set',
            'title'   => esc_html__('Footer Source Type', 'sawmall'),
            'options' => array(
                'd' => esc_html__('Default', 'sawmall'),
                'e' => esc_html__('Elementor', 'sawmall'),
            ),
            'default' => 'd',
        ),
        array(
            'id'       => 'footer_elementor_template',
            'type'     => 'select',
            'title'    => __('Template', 'sawmall'),
            'data'     => 'posts',
            'args'     => [
                'post_type' => [ 'elementor_library' ],
                'posts_per_page'	=> -1
            ],
            'required' => [ 'footer_source_type', '=', 'e' ],
        ),
        array(
            'id'       => 'footer_style_section_start',
            'type'     => 'section',
            'indent'      => true,
            'title'    => esc_html__('Footer Settings', 'sawmall'),
            'required' => array( 'footer_source_type', '=', 'd' ),
        ),
        array(
            'id'       => 'footer_style_settings',
            'type'     => 'image_select',
            'title'    => esc_html__('Choose Footer Styles', 'sawmall'),
            'subtitle' => esc_html__('Choose Footer Styles', 'sawmall'),
            'options'  => array(

                'footer_v1'  => array(
                    'alt' => esc_html__('Footer Style 1', 'sawmall'),
                    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer1.png',
                ),
				'footer_v2'  => array(
                    'alt' => esc_html__('Footer Style 2', 'sawmall'),
                    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer2.png',
                ),
				'footer_v3'  => array(
                    'alt' => esc_html__('Footer Style 3', 'sawmall'),
                    'img' => get_template_directory_uri() . '/assets/images/redux/footer/footer3.png',
                ),
            ),
            'required' => array( 'footer_source_type', '=', 'd' ),
            'default' => 'footer_set',
        ),


        /***********************************************************************
                                Footer Version 1 Start
        ************************************************************************/
        array(
            'id'       => 'footer_v1_settings_section_start',
            'type'     => 'section',
            'indent'      => true,
            'title'    => esc_html__('Footer Style One Settings', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
        ),
        array(
            'id'        => 'footer_social_media_tabs_v3',
            'type'      => 'repeater',
            'icon' => 'el-icon-thumbs-up',
            'title'     => __('Add Social Media', 'sawmall'),
			'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
            'group_values' => true,
            'sortable' => true,
            'fields'    => array(
                array(
                    'id' => 'select_social_media',
                    'type' => 'select',
                    'data' => get_fontawesome_icons(),
                    'title' => esc_html__('Choose Social Media', 'sawmall'),
                ),
                array(
                    'id'      => 'link_social_media',
                    'type'    => 'text',
                    'title'   => __('Text', 'sawmall'),
                ),
            )
        ),
		array(
            'id'       => 'footer_bg_img',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Background Image', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
        ),
		array(
            'id'      => 'copyright_text',
            'type'    => 'textarea',
            'title'   => __('Copyright Text', 'sawmall'),
            'desc'    => esc_html__('Enter the Copyright Text', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v1' ),
        ),
		/***********************************************************************
                                Footer Version 2 Start
        ************************************************************************/
        array(
            'id'       => 'footer_v2_settings_section_start',
            'type'     => 'section',
            'indent'      => true,
            'title'    => esc_html__('Footer Style Two Settings', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
        ),
		array(
            'id'       => 'footer_bg_img2',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Background Image', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
        ),
		array(
            'id'      => 'copyright_text2',
            'type'    => 'textarea',
            'title'   => __('Copyright Text', 'sawmall'),
            'desc'    => esc_html__('Enter the Copyright Text', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v2' ),
        ),
        /***********************************************************************
                                Footer Version 3 Start
        ************************************************************************/
        array(
            'id'       => 'footer_v3_settings_section_start',
            'type'     => 'section',
            'indent'      => true,
            'title'    => esc_html__('RTL Footer Style Settings', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
		array(
            'id'       => 'footer_bg_img3',
            'type'     => 'media',
            'url'      => true,
            'title'    => esc_html__('Background Image', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
		array(
            'id'      => 'copyright_text3',
            'type'    => 'textarea',
            'title'   => __('Copyright Text', 'sawmall'),
            'desc'    => esc_html__('Enter the Copyright Text', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
        array(
            'id'      => 'footer_menu_v3',
            'type'    => 'textarea',
            'title'   => __('Footer Menu Raw HTML', 'sawmall'),
            'desc'    => esc_html__('Enter the Footer Menu Raw HTML', 'sawmall'),
            'required' => array( 'footer_style_settings', '=', 'footer_v3' ),
        ),
		
        array(
            'id'       => 'footer_default_ed',
            'type'     => 'section',
            'indent'   => false,
            'required' => [ 'footer_source_type', '=', 'd' ],
        ),
    ),
);
