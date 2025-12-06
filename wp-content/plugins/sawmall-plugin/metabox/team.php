<?php
return array(
    'title'      => 'Sawmall Team Setting',
    'id'         => 'sawmall_meta_team',
    'icon'       => 'el el-cogs',
    'position'   => 'normal',
    'priority'   => 'core',
    'post_types' => array( 'sawmall_team' ),
    'sections'   => array(
        array(
            'id'     => 'sawmall_team_meta_setting',
            'fields' => array(
                array(
                    'id'    => 'designation',
                    'type'  => 'text',
                    'title' => esc_html__('Designation', 'sawmall'),
                ),
                array(
					'id'        => 'social_media_tabs',
					'type'      => 'repeater',
					'icon' => 'el-icon-thumbs-up',
					'title'     => __('Add Social Media', 'sawmall'),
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
                    'id'    => 'team_link',
                    'type'  => 'text',
                    'title' => esc_html__('Read More Link', 'sawmall'),
                ),
            ),
        ),
    ),
);
