<?php
return array(
    'title'      => 'Sawmall Testimonials Setting',
    'id'         => 'sawmall_meta_testimonials',
    'icon'       => 'el el-cogs',
    'position'   => 'normal',
    'priority'   => 'core',
    'post_types' => array( 'sawmall_testimonials' ),
    'sections'   => array(
        array(
            'id'     => 'sawmall_testimonials_meta_setting',
            'fields' => array(
                array(
                    'id'    => 'test_designation',
                    'type'  => 'text',
                    'title' => esc_html__('Designation', 'sawmall'),
                ),
                array(
                    'id'    => 'testimonial_rating',
                    'type'  => 'select',
                    'title' => esc_html__('Choose the Client Rating', 'sawmall'),
                    'options'  => array(
                        '1' => '1',
                        '2' => '2',
                        '3' => '3',
                        '4' => '4',
                        '5' => '5',
                    ),
                    'default'  => '5',
                ),
            ),
        ),
    ),
);
