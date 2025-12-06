<?php
return array(
    'title'      => 'Sawmall Project Setting',
    'id'         => 'sawmall_meta_projects',
    'icon'       => 'el el-cogs',
    'position'   => 'normal',
    'priority'   => 'core',
    'post_types' => array( 'sawmall_project' ),
    'sections'   => array(
        array(
            'id'     => 'sawmall_projects_meta_setting',
            'fields' => array(
                array(
					'id'    => 'dimension',
					'type'  => 'select',
					'title' => esc_html__( 'Choose the Extra width and Extra height', 'sawmall' ),
					'options'  => array(
						'normal_width' => esc_html__( 'Normal Width', 'sawmall' ),
						'normal_height' => esc_html__( 'Normal Height', 'sawmall' ),
						'extra_height' => esc_html__( 'Extra Height', 'sawmall' ),
						'extra_width' => esc_html__( 'Extra Width', 'sawmall' ),
					),
					'default'  => 'normal_width',
				),
				array(
                    'id'    => 'project_image_one',
                    'type'  => 'media',
                    'title' => esc_html__('Project Detail Image', 'sawmall'),
                ),
				array(
                    'id'    => 'project_image_two',
                    'type'  => 'media',
                    'title' => esc_html__('Project Detail Image Two', 'sawmall'),
                ),
                array(
                    'id'    => 'portfolio_subtitle',
                    'type'  => 'text',
                    'title' => esc_html__('Sub Title', 'sawmall'),
                ),
                array(
                    'id'    => 'portfolio_desc',
                    'type'  => 'textarea',
                    'title' => esc_html__('Project Description', 'sawmall'),
                ),
                array(
                    'id'        => 'projects_tabs',
                    'type'      => 'repeater',
                    'icon' => 'el-icon-thumbs-up',
                    'title'     => __('Project Information', 'sawmall'),
                    'group_values' => true,
                    'sortable' => true,
                    'fields'    => array(
                        array(
                            'id'      => 'tab_title',
                            'type'    => 'text',
                            'title'   => __('Title', 'sawmall'),
                        ),
                        array(
                            'id'      => 'tab_text',
                            'type'    => 'text',
                            'title'   => __('Text', 'sawmall'),
                        ),
                    )
                ),
                array(
                    'id' => 'show_quick_contact',
                    'type' => 'switch',
                    'title' => esc_html__('Show/Hide Contact Area', 'sawmall'),
                    'desc' => esc_html__('Enable to Show Contact Area', 'sawmall'),
                ),
                array(
                    'id'    => 'contact_subtitle',
                    'type'  => 'text',
                    'title' => esc_html__('Enter Contact SubTitle', 'sawmall'),
                    'required' => array('show_quick_contact', '=', true),
                ),
                array(
                    'id'    => 'contact_title',
                    'type'  => 'text',
                    'title' => esc_html__('Enter Contact Title', 'sawmall'),
                    'required' => array('show_quick_contact', '=', true),
                ),
                array(
                    'id'    => 'contact_desc',
                    'type'  => 'textarea',
                    'title' => esc_html__('Enter Contact Descritpion', 'sawmall'),
                    'required' => array('show_quick_contact', '=', true),
                ),
                array(
                    'id'    => 'contact_btn_title',
                    'type'  => 'text',
                    'title' => esc_html__('Enter Button Title', 'sawmall'),
                    'required' => array('show_quick_contact', '=', true),
                ),
				array(
                    'id'    => 'contact_btn_link',
                    'type'  => 'text',
                    'title' => esc_html__('Enter Button Link', 'sawmall'),
                    'required' => array('show_quick_contact', '=', true),
                ),
            ),
        ),
    ),
);
