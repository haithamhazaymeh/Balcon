<?php
/*
 * Permalinks Options
 */

return array(
    'title' => esc_html__('Permalinks','sawmall'),
    'id'    => 'section_c93098bcde',
    'icon'  => 'el el-briefcase',
    'desc'  => esc_html__('Section For Customize Permalinks.','sawmall'),
    'fields'=> array(
        array(
            'id' => 'indent_c8138f9cde',
            'type' => 'section',
            'indent' => true       
        ) ,      
        array(
            'title' => esc_html__('Project', 'sawmall'),
            'type'  => 'section',
            'id' => 'post_project',
            'indent' => true,
        ),
        array(
            'id'      => 'project_slug',
            'type'    => 'text',
            'title'   => esc_html__('Project Slug', 'sawmall'),
            'default' => 'sawmall_project',
            'desc'     => 'Same Slug used in Project Category. Default: sawmall_project',
        ),
        array(
            'id'      => 'project_name',
            'type'    => 'text',
            'title'   => esc_html__('Project Name', 'sawmall'),
            'default' => 'Project',
            'desc'     => 'Default: Project',
        ),
        array(
            'title' => esc_html__('Service', 'sawmall'),
            'type'  => 'section',
            'id' => 'post_service',
            'indent' => true,
        ),
        array(
            'id'      => 'service_slug',
            'type'    => 'text',
            'title'   => esc_html__('Service Slug', 'sawmall'),
            'default' => 'sawmall_service',
            'desc'     => 'Same Slug used in Service Category. Default: sawmall_service',
        ),
        array(
            'id'      => 'service_name',
            'type'    => 'text',
            'title'   => esc_html__('Service Name', 'sawmall'),
            'default' => 'Service',
            'desc'     => 'Default: Services',
        ),
        array(
            'title' => esc_html__('Team', 'sawmall'),
            'type'  => 'section',
            'id' => 'post_team',
            'indent' => true,
        ),
        array(
            'id'      => 'team_slug',
            'type'    => 'text',
            'title'   => esc_html__('Team Slug', 'sawmall'),
            'default' => 'sawmall_team',
            'desc'     => 'Same Slug used in Team Category. Default: sawmall_team',
        ),
        array(
            'id'      => 'team_name',
            'type'    => 'text',
            'title'   => esc_html__('Team Name', 'sawmall'),
            'default' => 'Team',
            'desc'     => 'Default: Team',
        ),
        array(
            'title' => esc_html__('Testimonials', 'sawmall'),
            'type'  => 'section',
            'id' => 'post_testimonial',
            'indent' => true,
        ),
        array(
            'id'      => 'testimonial_slug',
            'type'    => 'text',
            'title'   => esc_html__('Testimonials Slug', 'sawmall'),
            'default' => 'et_testimonials',
            'desc'     => 'Same Slug used in Testimonial Category. Default: sawmall_testimonials',
        ),
        array(
            'id'      => 'faqs_name',
            'type'    => 'text',
            'title'   => esc_html__('Faqs Name', 'sawmall'),
            'default' => 'Faqs',
            'desc'     => 'Default: Faqs',
        ),
        array(
            'title' => esc_html__('Faqs', 'sawmall'),
            'type'  => 'section',
            'id' => 'post_faqs',
            'indent' => true,
        ),
        array(
            'id'      => 'faqs_slug',
            'type'    => 'text',
            'title'   => esc_html__('Faqs Slug', 'sawmall'),
            'default' => 'sawmall_faqs',
            'desc'     => 'Same Slug used in Faqs Category. Default: sawmall_faqs',
        ),
        array(
            'id'      => 'faqs_name',
            'type'    => 'text',
            'title'   => esc_html__('Faqs Name', 'sawmall'),
            'default' => 'Faqs',
            'desc'     => 'Default: Faqs',
        ),
    ),
); 
?>