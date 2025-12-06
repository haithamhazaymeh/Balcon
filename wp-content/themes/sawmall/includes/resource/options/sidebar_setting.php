<?php

return array(

    'title'         => esc_html__('Custom Sidebar Settings', 'sawmall'),
    'id'            => 'sidebar_setting',
    'desc'          => '',
    'icon'          => 'eicon-sidebar',
    'fields'        => array(
        array(
            'id' => 'custom_sidebar_name',
            'type' => 'multi_text',
            'title' => esc_html__('Dynamic Custom Sidebar', 'sawmall'),
            'desc' => esc_html__('This section is used to create custom sidebar', 'sawmall')
            ),
    ),
);
