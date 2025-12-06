<?php
return array(
    'title'      => 'Sawmall Service Setting',
    'id'         => 'sawmall_meta_service',
    'icon'       => 'el el-cogs',
    'position'   => 'normal',
    'priority'   => 'core',
    'post_types' => array( 'sawmall_service' ),
    'sections'   => array(
        array(
            'id'     => 'sawmall_service_meta_setting',
            'fields' => array(
                array(
                    'id'       => 'service_icon',
                    'type'     => 'select',
                    'title'    => esc_html__('Service Icons', 'sawmall'),
                    'options'  => get_fontawesome_icons(),
                ),
                array(
                    'id'       => 'service_image',
                    'type'     => 'media',
                    'url'      => true,
                    'title'    => esc_html__('Service Detail Image', 'sawmall'),
                    'desc'     => esc_html__('Insert Service Detail Page Image URl', 'sawmall'),
                ),
            ),
        ),
    ),
);
