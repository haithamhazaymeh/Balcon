<?php

return array(
    'title'      => esc_html__('Color Scheme', 'sawmall'),
    'id'         => 'color_scheme_setting',
    'desc'       => '',
    'subsection' => false,
    'icon'       => 'el el-tint',
    'fields'     => array(

        array(
            'id' => 'info_N7VD05',
            'type' => 'info',
            'style' => 'custom',
            'color' => '#81d742',
            'title' => __('This section contains options for site colors', 'sawmall') ,
        ) ,

        array(
            'id' => 'indent_N7VDM0M',
            'type' => 'section',
            'indent' => true
        ) ,

        array(
            'id'        => 'sawmall_custom_color',
            'type'      => 'button_set',
            'title'     => esc_html__( 'Use Custom Color','sawmall'),
            
            'options'   => array(
                            'yes' => esc_html__('Yes','sawmall'),
                            'no' => esc_html__('No','sawmall')
                        ),
            'default'   => esc_html__('no','sawmall')
        ),
        
       
        
        array(
            'id' => 'main_color_scheme',
            'type' => 'color',
            'title' => esc_html__('Primary Color (Blue)', 'sawmall') ,         
            'subtitle' => esc_html__('Replace With Your Color', 'sawmall') ,       
            'mode' => 'background',
            'required' => array(
                'sawmall_custom_color',
                '=',
                'yes'
            ) ,
            'transparent' => false
        ) ,
    ),
);
