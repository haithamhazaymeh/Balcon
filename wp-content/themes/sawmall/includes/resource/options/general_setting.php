<?php
$styles = [];
foreach (range(1, 28) as $val) {
    $styles[$val] = sprintf(esc_html__('Style %s', 'sawmall'), $val);
}

return  array(
    'title'      => esc_html__('General Setting', 'sawmall'),
    'id'         => 'general_setting',
    'desc'       => '',
    'icon'       => 'eicon-global-settings',
    'fields'     => array(
        array(
            'id' => 'theme_preloader',
            'type' => 'switch',
            'title' => esc_html__('Enable Preloader', 'sawmall'),
            'default' => false,
        ),
        array(
            'id' => 'theme_enable_rtl',
            'type' => 'switch',
            'title' => esc_html__('Enable RTL', 'sawmall'),
            'default' => false,
        ),
        array(
            'id' => 'disable_sticky_menus',
            'type' => 'switch',
            'title' => esc_html__('Disable Sticky Menus', 'sawmall'),
            'default' => false,
        ),
    ),
);
