<?php

namespace SAWMALLPLUGIN\Element;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Widget_Base;
use Elementor\Utils;
use Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use Elementor\Plugin;

/**
 * Elementor button widget.
 * Elementor widget that displays a button with the ability to control every
 * aspect of the button design.
 *
 * @since 1.0.0
 */
class News_Grid_View extends Widget_Base
{

    /**
     * Get widget name.
     * Retrieve button widget name.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget name.
     */
    public function get_name()
    {
        return 'sawmall_news_grid_view';
    }

    /**
     * Get widget title.
     * Retrieve button widget title.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget title.
     */
    public function get_title()
    {
        return esc_html__('Sawmall News Grid View', 'sawmall');
    }

    /**
     * Get widget icon.
     * Retrieve button widget icon.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-library-open';
    }

    /**
     * Get widget categories.
     * Retrieve the list of categories the button widget belongs to.
     * Used to determine where to display the widget in the editor.
     *
     * @since  2.0.0
     * @access public
     * @return array Widget categories.
     */
    public function get_categories()
    {
        return [ 'sawmall' ];
    }

    /**
     * Register button widget controls.
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since  1.0.0
     * @access protected
     */
    protected function register_controls()
    {
        $this->start_controls_section(
            'news_grid_view',
            [
                'label' => esc_html__('Sawmall News Grid View', 'sawmall'),
            ]
        );
		$this->add_control(
			'layout_control',
			[
				'label'       => __( 'Template Layout', 'sawmall' ),
				'type'        => 'elementor-layout-control',
				'default' => 'one',
				'options' => [
					'one' => [
						'label' => esc_html__('Layout 1', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/news/news-02.png'
					],
					'two' => [
						'label' => esc_html__('Layout 2', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/news/news-04.png'
					],
				],
			]
		);
        $this->add_control(
            'title',
            [
                'label'       => __('Title', 'sawmall'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your title', 'sawmall'),
				'condition'             => [
					'layout_control'  =>  'one'
				]
            ]
        );
		$this->add_control(
			'col_grid',
			[
				'label'   => esc_html__( 'Choose Column', 'sawmall' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'three',
				'options' => array(
					'one' => esc_html__( 'One Column Grid ', 'sawmall'),
					'two'  => esc_html__( 'Two Column Grid', 'sawmall' ),
					'three'  => esc_html__( 'Three Column Grid', 'sawmall' ),
					'four'  => esc_html__( 'Four Column Grid', 'sawmall' ),
					'five'  => esc_html__( 'Six Column Grid', 'sawmall' ),
				),
			]
		);
        $this->add_control(
            'query_number',
            [
                'label'   => esc_html__('Number of post', 'sawmall'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 3,
                'min'     => 1,
                'max'     => 100,
                'step'    => 1,
            ]
        );
        $this->add_control(
            'query_orderby',
            [
                'label'   => esc_html__('Order By', 'sawmall'),
                'type'    => Controls_Manager::SELECT,
				'label_block' => true,
                'default' => 'date',
                'options' => array(
                    'date'       => esc_html__('Date', 'sawmall'),
                    'title'      => esc_html__('Title', 'sawmall'),
                    'menu_order' => esc_html__('Menu Order', 'sawmall'),
                    'rand'       => esc_html__('Random', 'sawmall'),
                ),
            ]
        );
        $this->add_control(
            'query_order',
            [
                'label'   => esc_html__('Order', 'sawmall'),
				'label_block' => true,
                'type'    => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => array(
                    'DESC' => esc_html__('DESC', 'sawmall'),
                    'ASC'  => esc_html__('ASC', 'sawmall'),
                ),
            ]
        );
        $this->add_control(
            'query_category',
            [
				'type' => Controls_Manager::SELECT,
				'label' => esc_html__('Category', 'sawmall'),
				'label_block' => true,
				'options' => get_blog_categories()
			]
        );
		$this->add_control(
			'show_pagination',
			[
				'label'       => __( 'ON/OFF Show Pagination Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);
        $this->end_controls_section();
    
		/** Style Tab **/
		$this->register_style_background_controls();
    }
		
	/************************************************************************
								Tab Style Start
	*************************************************************************/
	
	protected function register_style_background_controls()
	{
		
		/**Layout Control Style**/		
		$this->start_controls_section(
			'sawmall_layout_style',
			[
				'label' => esc_html__('Cleanex Layout Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'sawmall_layout_margin',
			[
				'label'              => __( 'Spacing', 'sawmall' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px', 'em', '%' ],
				'selectors'          => [
					'{{WRAPPER}} .news-section-three' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .blog-page-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				],
				'frontend_available' => true,
			]
		);
		$this->add_responsive_control(
			'sawmall_layout_padding',
			[
				'label'              => __( 'Gapping', 'sawmall' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => [ 'px', 'em', '%' ],
				'selectors'          => [
					'{{WRAPPER}} .news-section-three' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .blog-page-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					
				],
				'frontend_available' => true,
			]
		);
		$this->add_control(
			'sawmall_layout_background',
			[
				'label'                 => __( 'Background', 'sawmall' ),
				'type'                  => Controls_Manager::HEADING,
				'separator'             => 'before',
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'sawmall_layout_bgtype',
				'label' => __( 'Button Background', 'sawmall' ),
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => 
					'{{WRAPPER}} .news-section-three,
					 {{WRAPPER}} .blog-page-section
					',				
			]
		);
		$this->end_controls_section();
		
		/** title Style**/		
		$this->start_controls_section(
			'title_style',
			[
				'label' => esc_html__('Title Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'  =>  'one'
				]
			]
		);
		$this->add_control(
			'show_title_style',
			[
				'label'       => __( 'ON/OFF Title Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);	
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .sec-title h2',
                'separator' => 'before',
				'condition'             => [
					'show_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .sec-title h2' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'border_one_color',
            [
                'label' => __('Border V1 Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .sec-title .separate:before' => 'background-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'border_two_color',
            [
                'label' => __('Border V2 Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .sec-title .separate:after' => 'background-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_title_style'    => 'yes',
				]
            ]
        );
		$this->end_controls_section();
		
		/**Loop Item Style**/
		$this->start_controls_section(
			'loop_item_style',
			[
				'label' => esc_html__('Loop Item Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		//Content
		$this->add_control(
			'show_loop_meta_style',
			[
				'label'       => __( 'ON/OFF Loop Meta Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);	
		$this->add_control(
            'loop_meta_icon_color',
            [
                'label' => __('Loop Meta Icon Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .post-meta li span' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_meta_style'    => 'yes',
				]
            ]
        );
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'loop_meta_typography',
                'label' => __('Loop Meta Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .post-meta li',                 
                'separator' => 'before',
				'condition'             => [
					'show_loop_meta_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_meta_color',
            [
                'label' => __('Loop Meta Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .post-meta li' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_meta_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_meta_border_color',
            [
                'label' => __('Loop Meta Border Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .post-meta li' => 'border-color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_meta_style'    => 'yes',
				]
            ]
        );
		//Loop Title
		$this->add_control(
			'show_loop_title_style',
			[
				'label'       => __( 'ON/OFF Loop Title Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);	
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'loop_title_typography',
                'label' => __('Title Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .news-block-four .inner-box .lower-content h3',                 
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_title_color',
            [
                'label' => __('Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .news-block-four .inner-box .lower-content h3 a' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_title_hover_color',
            [
                'label' => __('Title Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .news-block-four .inner-box .lower-content h3 a:hover' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		//Button Style
		$this->add_control(
			'show_btn_style',
			[
				'label'       => __( 'ON/OFF Button Style', 'volia' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'volia' ),
				'label_off' => esc_html__( 'Hide', 'volia' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);	
		$this->add_control(
			'yt_btn_background',
			[
				'label'                 => __( 'Button Background', 'volia' ),
				'type'                  => Controls_Manager::HEADING,
				'separator'             => 'before',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'btn_bgtype',
				'label' => __( 'Button Background', 'volia' ),
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .read-more',				
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_control(
			'hover_background',
			[
				'label'                 => __( 'Button Hover Background', 'volia' ),
				'type'                  => Controls_Manager::HEADING,
				'separator'             => 'before',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'btn_hover_bg_bgtype',
				'label' => __( 'Button Hover Background', 'volia' ),
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => '{{WRAPPER}} .read-more:hover',				
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_control(
			'show_border_radius',
			[
				'label'       => __( 'ON/OFF Button Radius Style', 'volia' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'volia' ),
				'label_off' => esc_html__( 'Hide', 'volia' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_control(
            'btn_border_radius',
            [
                'label' => esc_html__('Border Radius', 'volia'),
                'type' => Controls_Manager::DIMENSIONS,
                'separator' => 'before',
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .read-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
				'condition'             => [
					'show_border_radius'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'show_border_type',
			[
				'label'       => __( 'ON/OFF Border Style', 'volia' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'volia' ),
				'label_off' => esc_html__( 'Hide', 'volia' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'btn_border_type',
                'selector' => '{{WRAPPER}} .read-more',				
				'separator' => 'before',
				'condition'             => [
					'show_border_type'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'btn_border_hover_color',
            [
                'label' => __('Button Border Hover Color', 'volia'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .read-more:hover' => 'border-color: {{VALUE}}!important',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_border_type'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'show_box_shadow',
			[
				'label'       => __( 'ON/OFF Box Shadow Style', 'volia' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'volia' ),
				'label_off' => esc_html__( 'Hide', 'volia' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'border_box_shadow',
                'selector' => 
					'{{WRAPPER}} .read-more',				
				'separator' => 'before',
				'condition'             => [
					'show_box_shadow'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'show_btn_padding',
			[
				'label'       => __( 'ON/OFF Padding Style', 'volia' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'volia' ),
				'label_off' => esc_html__( 'Hide', 'volia' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_responsive_control(
            'btn_padding',
            [
                'label'              => __( 'Padding', 'volia' ),
                'type'               => Controls_Manager::DIMENSIONS,
                'size_units'         => [ 'px', 'em', '%' ],
                'selectors'          => [
                    '{{WRAPPER}} .read-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
                ],
				
                'frontend_available' => true,
				'condition'             => [
					'show_btn_padding'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'show_typo_color',
			[
				'label'       => __( 'ON/OFF Typography and Color Style', 'volia' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'volia' ),
				'label_off' => esc_html__( 'Hide', 'volia' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'btn_title_typography',
                'label' => __('Button Text Typography', 'volia'),
                'selector' => 
					'{{WRAPPER}} .read-more',				
                'separator' => 'before',
				'condition'             => [
					'show_typo_color'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'btn_title_color',
            [
                'label' => __('Button Text Color', 'volia'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .read-more' => 'color: {{VALUE}}!important',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_typo_color'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'btn_title_hover_color',
            [
                'label' => __('Button Text Hover Color', 'volia'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .read-more:hover' => 'color: {{VALUE}}!important',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_typo_color'    => 'yes',
				]
            ]
        );
		$this->end_controls_section();
	}

    /**
     * Render button widget output on the frontend.
     * Written in PHP and used to generate the final HTML.
     *
     * @since  1.0.0
     * @access protected
     */
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $allowed_tags = wp_kses_allowed_html('post');
		$layout = $settings[ 'layout_control' ];
		$grid_col = $settings['col_grid'];
		
		if( $grid_col === 'one' ){
			$classes = 'col-xl-12 col-lg-12 col-md-12 col-sm-12';
		}elseif( $grid_col == 'two' ){
			$classes = 'col-xl-6 col-lg-6 col-md-6 col-sm-12';
		}elseif( $grid_col == 'three' ){
			$classes = 'col-xl-4 col-lg-6 col-md-6 col-sm-12';
		}elseif( $grid_col == 'four' ){
			$classes = 'col-xl-3 col-lg-6 col-md-6 col-sm-12';
		}elseif( $grid_col == 'five' ){
			$classes = 'col-xl-2 col-lg-6 col-md-6 col-sm-12';
		}else{
			$classes = 'col-lg-4 col-md-6 col-sm-12';
		}
		
        $paged = sawmall_set($_POST, 'paged') ? esc_attr($_POST['paged']) : 1;

        $this->add_render_attribute('wrapper', 'class', 'templatepath-sawmall');
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => sawmall_set($settings, 'query_number'),
            'orderby'        => sawmall_set($settings, 'query_orderby'),
            'order'          => sawmall_set($settings, 'query_order'),
            'paged'         => $paged
        );
        if (sawmall_set($settings, 'query_category')) {
            $args['category_name'] = sawmall_set($settings, 'query_category');
        }
        $query = new \WP_Query($args);
        if ($query->have_posts()) 
		{ ?>
		
        
        <?php if( $layout === 'two' ): ?>
        
        <!-- Blog Page Section -->
        <section class="blog-page-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <!-- News Block -->
                    <div class="news-block col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-box">
                            <?php if(has_post_thumbnail()): ?>
                            <div class="image">
                                <a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php the_post_thumbnail('sawmall_470x270'); ?></a>
                            </div>
                            <?php endif; ?>
                            <div class="lower-content">
                                <ul class="post-meta">
                                    <li><span class="fa fa-user"></span> &nbsp; <?php the_author(); ?></li>
                                    <li><span class="fa fa-calendar"></span> &nbsp; <?php echo get_the_date('M d, Y'); ?></li>
                                    <li><span class="fa fa-comments"></span> &nbsp; <?php comments_number( wp_kses(__('Comments 0' , 'sawmall'), true), wp_kses(__('Comment 1' , 'sawmall'), true), wp_kses(__('Comments %' , 'sawmall'), true)); ?></li>
                                </ul>
                                <h3><a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php the_title(); ?></a></h3>
                                <a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>" class="read-more"><?php esc_html_e('Read More', 'sawmall'); ?></a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                
                <?php if($settings['show_pagination']){ ?>
                <!--Post Share Options-->
                <div class="styled-pagination text-center clearfix">
                    <?php sawmall_the_pagination2(array('total'=>$query->max_num_pages, 'next_text' => '<i class="fa fa-angle-right"></i> ', 'prev_text' => '<i class="fa fa-angle-left"></i>')); ?>
                </div>
                <?php } ?>
                
            </div>
        </section>
        <!-- End Blog Page Section -->
        
        <?php else: ?>
        
        <!-- News Section Two -->
        <section class="news-section-three">
            <div class="auto-container">
                <?php if($settings['title']): ?>
                <!-- Sec Title -->
                <div class="sec-title centered">
                    <h2><?php echo wp_kses($settings['title'], true); ?></h2>
                    <div class="separate"></div>
                </div>
                <?php endif; ?>
                <div class="row clearfix">
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <!-- News Block -->
                    <div class="news-block-four <?php echo esc_attr( $classes );?>">
                        <div class="inner-box wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <?php if(has_post_thumbnail()): ?>
                            <div class="image">
                                <a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php the_post_thumbnail('sawmall_370x270'); ?></a>
                            </div>
                            <?php endif; ?>
                            <div class="lower-content">
                                <ul class="post-meta">
                                    <li><span class="fa fa-user"></span> &nbsp; <?php the_author(); ?></li>
                                    <li><span class="fa fa-calendar"></span> &nbsp; <?php echo get_the_date('M d, Y'); ?></li>
                                    <li><span class="fa fa-comments"></span> &nbsp; <?php comments_number( wp_kses(__('Comments 0' , 'sawmall'), true), wp_kses(__('Comment 1' , 'sawmall'), true), wp_kses(__('Comments %' , 'sawmall'), true)); ?></li>
                                </ul>
                                <h3><a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php the_title(); ?></a></h3>
                                <a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>" class="read-more"><?php esc_html_e('Read More', 'sawmall'); ?></a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    
                </div>
            </div>
        </section>
        <!-- End News Section Two -->
        
        <?php endif; }
        wp_reset_postdata();
    }
}