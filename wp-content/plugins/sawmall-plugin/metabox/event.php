<?php
return array(
    'title'      => 'Sawmall Evant Setting',
    'id'         => 'sawmall_meta_event',
    'icon'       => 'el el-cogs',
    'position'   => 'normal',
    'priority'   => 'core',
    'post_types' => array( 'tribe_events' ),
    'sections'   => array(
        array(
            'id'     => 'sawmall_event_meta_setting',
            'fields' => array(
                array(
                    'id'    => 'video',
                    'type'  => 'text',
                    'title' => esc_html__('Video Link', 'sawmall'),
                ),

            ),
        ),
    ),
);
