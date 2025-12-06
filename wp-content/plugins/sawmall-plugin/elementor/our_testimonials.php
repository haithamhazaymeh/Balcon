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
class Our_Testimonials extends Widget_Base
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
        return 'sawmall_our_testimonials';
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
        return esc_html__('Sawmall Testimonials', 'sawmall');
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
	
	public function get_script_depends() {
		wp_register_script( 'testimonial-carousel', YT_URL . 'assets/js/testimonials-carousel.js', [ 'elementor-frontend' ], '1.0.0', true );
		return [ 'testimonial-carousel' ];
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
            'our_testimonials',
            [
                'label' => esc_html__('Sawmall Testimonials', 'sawmall'),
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
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/testimonials/testimonial-01.png'
					],
					'two' => [
						'label' => esc_html__('Layout 2', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/testimonials/testimonial-02.png'
					],
					'three' => [
						'label' => esc_html__('Layout 3', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/testimonials/testimonial-03.png'
					],
				],
			]
		);
		$this->add_control(
			'bg_img',
			[
				'label' => esc_html__('Background Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
				'condition'   => [ 
					'layout_control' => ['two', 'three'] 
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
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three'] 
				],
            ]
        );
        $this->add_control(
            'text_limit',
            [
                'label'   => esc_html__('Text Limit', 'sawmall'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 3,
                'min'     => 1,
                'max'     => 100,
                'step'    => 1,
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three']
				],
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
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three']
				],
            ]
        );
        $this->add_control(
            'query_orderby',
            [
                'label'   => esc_html__('Order By', 'sawmall'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'date',
                'options' => array(
                    'date'       => esc_html__('Date', 'sawmall'),
                    'title'      => esc_html__('Title', 'sawmall'),
                    'menu_order' => esc_html__('Menu Order', 'sawmall'),
                    'rand'       => esc_html__('Random', 'sawmall'),
                ),
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three']
				],
            ]
        );
        $this->add_control(
            'query_order',
            [
                'label'   => esc_html__('Order', 'sawmall'),
                'type'    => Controls_Manager::SELECT,
                'default' => 'DESC',
                'options' => array(
                    'DESc' => esc_html__('DESC', 'sawmall'),
                    'ASC'  => esc_html__('ASC', 'sawmall'),
                ),
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three'] 
				],
            ]
        );
        $this->add_control(
            'query_category',
            [
				'type' => Controls_Manager::SELECT,
				'label' => esc_html__('Category', 'sawmall'),
				'options' => get_testimonials_categories(),
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three']
				],
			]
        );
		
		$this->add_control(
            'form_title',
            [
                'label'       => __('Form Title', 'sawmall'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Form Title', 'sawmall'),
				'condition'   => [ 
					'layout_control' => 'two'
				],
            ]
        );
		$this->add_control(
            'contact_form_url',
            [
                'label'       => __('Contact Form 7 Url', 'sawmall'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Contact Form 7 Url', 'sawmall'),
				'condition'   => [ 
					'layout_control' => 'two'
				],
            ]
        );
        $this->end_controls_section();
		
		/**Carousel Setting Start**/
		$this->start_controls_section(
			'carousel',
			[
				'label' => esc_html__( 'Carousel Setting', 'sawmall' ),
				'condition'   => [ 
					'layout_control' => ['one', 'two', 'three']
				],
			]
		);
		$this->add_control(
			'infinite',
			[
				'label' => __( 'infinite Loop?', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __( 'Show', 'sawmall' ),
				'label_off' => __( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);
		$this->add_responsive_control(
			'items_show',
			[
				'label' => esc_html__( 'No. of Items', 'sawmall' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 100,
				'default' => 3,
			]
		);
		$this->add_responsive_control(
			'image_item_gap',
			[
				'label' => __( 'Item Gap', 'sawmall' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 100,
				'default' => 30,
			]
		);
		$this->add_control(
			'autoplay',
			[
				'label' => __( 'Autoplay?', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __( 'Show', 'sawmall' ),
				'label_off' => __( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
		$this->add_control(
			'autoplay_speed',
			array(
				'label'       => __( 'Animation Speed', 'sawmall' ),
				'label_block' => true,
				'type'        => Controls_Manager::TEXT,
				'default'     => __( '2500', 'sawmall' ),
			)
		);
		$this->add_control(
            'sawmall_nav_heading',
            [
                'label' => __('Navigation', 'sawmall'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
			]
        );
		$this->add_control(
			'arrows',
			[
				'label' => __( 'Enable Arrows?', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __( 'Show', 'sawmall' ),
				'label_off' => __( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
		$this->add_control(
			'dots',
			[
				'label' => __( 'Enable Dots?', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __( 'Show', 'sawmall' ),
				'label_off' => __( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => '',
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
					'{{WRAPPER}} .testimonial-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .testimonial-section-two' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .testimonial-section-three' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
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
					'{{WRAPPER}} .testimonial-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .testimonial-section-two' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .testimonial-section-three' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					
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
					'{{WRAPPER}} .testimonial-section,
				     {{WRAPPER}} .testimonial-section-two,
					 {{WRAPPER}} .testimonial-section-three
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
					'layout_control'  =>  ['one', 'two', 'three']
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
				'condition'             => [
					'layout_control'  =>  ['one', 'two', 'three']
				]
			]
		);
		//Content
		$this->add_control(
			'show_loop_content_style',
			[
				'label'       => __( 'ON/OFF Loop Content Style', 'sawmall' ),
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
                'name' => 'loop_content_typography',
                'label' => __('Loop Content Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .text',                 
                'separator' => 'before',
				'condition'             => [
					'show_loop_content_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_content_color',
            [
                'label' => __('Loop Content Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .text' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_content_style'    => 'yes',
				]
            ]
        );
		//Author Name
		$this->add_control(
			'show_loop_title_style',
			[
				'label'       => __( 'ON/OFF Author Name Style', 'sawmall' ),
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
                'label' => __('Author Name Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .author-name,
					 {{WRAPPER}} .testimonial-block-three .inner-box .lower-box h3
					',                 
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_title_color',
            [
                'label' => __('Author Name Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .author-name' => 'color: {{VALUE}}',
					'{{WRAPPER}} .testimonial-block-three .inner-box .lower-box h3' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		//Author Designation
		$this->add_control(
			'show_loop_designation_style',
			[
				'label'       => __( 'ON/OFF Author Designation Style', 'sawmall' ),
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
                'name' => 'loop_designation_typography',
                'label' => __('Author Designation Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .designation',                 
                'separator' => 'before',
				'condition'             => [
					'show_loop_designation_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_designation_color',
            [
                'label' => __('Author Designation Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .designation' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_designation_style'    => 'yes',
				]
            ]
        );
		$this->end_controls_section();
		
		/** Form Style **/		
		$this->start_controls_section(
			'form_bg_style',
			[
				'label' => esc_html__('Form Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'  =>  'two'
				]
			]
		);
		$this->add_control(
			'show_form_bg_style',
			[
				'label'       => __( 'ON/OFF Form BG Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);
		$this->add_control(
            'form_bg_color',
            [
                'label' => __('Form BG Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .testimonial-section-two .form-column .inner-column' => 'background-color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_form_bg_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'form_border_radius',
			[
				'label' => esc_html__('Shape Border Radius', 'sawmall'),
				'type' => Controls_Manager::DIMENSIONS,
				'separator' => 'before',
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .testimonial-section-two .form-column .inner-column' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				],
				'condition'             => [
					'show_form_bg_style'    => 'yes',
				]
			]
		);
		$this->add_control(
			'show_form_title_style',
			[
				'label'       => __( 'ON/OFF Form Title Style', 'sawmall' ),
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
                'name' => 'form_title_typography',
                'label' => __('Form Title Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .testimonial-section-two .form-column h2',
                'separator' => 'before',
				'condition'             => [
					'show_form_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'form_title_color',
            [
                'label' => __('Form Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .testimonial-section-two .form-column h2' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_form_title_style'    => 'yes',
				]
            ]
        );
		$this->end_controls_section();
		
		/*******************
		Arrow Styling Start
		*******************/
		$this->start_controls_section(
			'carousel_navigation_arrow',
			[
				'label' => esc_html__('Navigation - Arrow', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		
		/******Tabs Start**********/
		
		$this->start_controls_tabs( 'sawmall_tabs_nav_position' );
			
			$this->start_controls_tab(
				'sawmall_tab_navs_position_left',
				[
					'label' => __( 'Left Arrow', 'sawmall' ),
				]
			);
			$this->add_control(
				'arrow_position_toggle',
				[
					'label' => __( 'Position', 'sawmall' ),
					'type' => Controls_Manager::POPOVER_TOGGLE,
					'label_off' => __( 'None', 'sawmall' ),
					'label_on' => __( 'Custom', 'sawmall' ),
					'return_value' => 'yes',
				]
			);
			/******Popup Start**********/
			$this->start_popover();
				$this->add_responsive_control(
					'arrow_position_y',
					[
						'label' => __( 'Vertical', 'sawmall' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => ['px', '%'],
						'condition' => [
							'arrow_position_toggle' => 'yes'
						],
						'range' => [
							'px' => [
								'min' => -100,
								'max' => 500,
							],
							'%' => [
								'min' => -110,
								'max' => 110,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .owl-carousel .owl-nav .owl-prev' => 'top: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .service-style1-carousel.owl-nav-style-one.owl-theme .owl-nav:before' => 'top: {{SIZE}}{{UNIT}};',
						],
					]
				);
				$this->add_responsive_control(
					'arrow_position_x',
					[
						'label' => __( 'Horizontal', 'sawmall' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => ['px', '%'],
						'condition' => [
							'arrow_position_toggle' => 'yes'
						],
						'range' => [
							'px' => [
								'min' => -100,
								'max' => 500,
							],
							'%' => [
								'min' => -110,
								'max' => 110,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .owl-carousel .owl-nav .owl-prev' => 'left: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .service-style1-carousel.owl-nav-style-one.owl-theme .owl-nav:before' => 'left: {{SIZE}}{{UNIT}};',
						],
					]
				);
			$this->end_popover();
			$this->add_control(
				'nav_arrow_position',
				[
					'label' => esc_html__( 'Position', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'relative'  => esc_html__( 'Relative', 'textdomain' ),
						'absolute' => esc_html__( 'Absolute', 'textdomain' ),
						'fixed' => esc_html__( 'Fixed', 'textdomain' ),
					],
					'selectors' => [
						'{{WRAPPER}} .owl-carousel .owl-nav .owl-prev' => 'position: {{VALUE}};',
						'{{WRAPPER}} .service-style1-carousel.owl-nav-style-one.owl-theme .owl-nav:after' => 'position: {{VALUE}};',
					],
				]
			);
			
			$this->end_controls_tab();
		
			$this->start_controls_tab(
				'sawmall_tab_navs_position_right',
				[
					'label' => __( 'Right Arrow', 'sawmall' ),
				]
			);
			$this->add_control(
				'right_arrow_position_toggle',
				[
					'label' => __( 'Position', 'sawmall' ),
					'type' => Controls_Manager::POPOVER_TOGGLE,
					'label_off' => __( 'None', 'sawmall' ),
					'label_on' => __( 'Custom', 'sawmall' ),
					'return_value' => 'yes',
				]
			);
			$this->start_popover();
				$this->add_responsive_control(
					'right_arrow_position_y',
					[
						'label' => __( 'Vertical', 'sawmall' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => ['px', '%'],
						'condition' => [
							'arrow_position_toggle' => 'yes'
						],
						'range' => [
							'px' => [
								'min' => -100,
								'max' => 500,
							],
							'%' => [
								'min' => -110,
								'max' => 110,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .owl-carousel .owl-nav .owl-next' => 'top: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .service-style1-carousel.owl-nav-style-one.owl-theme .owl-nav:after' => 'top: {{SIZE}}{{UNIT}};',
						],
					]
				);
				$this->add_responsive_control(
					'right_arrow_position_x',
					[
						'label' => __( 'Horizontal', 'sawmall' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => ['px', '%'],
						'condition' => [
							'arrow_position_toggle' => 'yes'
						],
						'range' => [
							'px' => [
								'min' => -100,
								'max' => 500,
							],
							'%' => [
								'min' => -110,
								'max' => 110,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .owl-carousel .owl-nav .owl-next' => 'right: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .service-style1-carousel.owl-nav-style-one.owl-theme .owl-nav:after' => 'right: {{SIZE}}{{UNIT}};',
						],
					]
				);
			$this->end_popover();
			$this->add_control(
				'rightnav_arrow_position',
				[
					'label' => esc_html__( 'Position', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => [
						'relative'  => esc_html__( 'Relative', 'textdomain' ),
						'absolute' => esc_html__( 'Absolute', 'textdomain' ),
						'fixed' => esc_html__( 'Fixed', 'textdomain' ),
					],
					'selectors' => [
						'{{WRAPPER}} .owl-carousel .owl-nav .owl-next' => 'position: {{VALUE}};',
						'{{WRAPPER}} .service-style1-carousel.owl-nav-style-one.owl-theme .owl-nav:after' => 'position: {{VALUE}};',
					],
				]
			);
		$this->end_controls_tabs();
		
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'btn_title_typography',
                'label' => __('Button Text Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .owl-carousel .owl-nav button span',				
                'separator' => 'before',
			]
        );
		$this->add_control(
			'arrow_nav_size',
			[
				'label' => __( 'Width', 'sawmall' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .owl-carousel .owl-nav button' => 'width: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_control(
			'arrow_nav_heigt_size',
			[
				'label' => __( 'Height', 'sawmall' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .owl-carousel .owl-nav button' => 'height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		
		$this->add_control(
            'arrow_border_radius',
            [
                'label' => __('Border Radius', 'sawmall'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .owl-carousel .owl-nav button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
            ]
        );
		
		$this->add_responsive_control(
			'arrow_nav_padding',
			array(
				'label'      => __('Padding', 'sawmall'),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array('px', '%'),
				'selectors'  => array(
					'.owl-carousel .owl-nav button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}!important;',
					
				),
			)
		);
		
		$this->start_controls_tabs( 'sawmall_tabs_nav' );
		$this->start_controls_tab(
			'sawmall_tab_navs_normal',
			[
				'label' => __( 'Normal', 'sawmall' ),
			]
		);
		$this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'navigation_border_type',
                'selector' => '{{WRAPPER}} .owl-carousel .owl-nav button',				
				'separator' => 'before',
            ]
        );
		$this->add_control(
			'navigation_bg_color',
			array(
				'label'     => __('Background Color', 'sawmall'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .owl-carousel .owl-nav button' => 'background-color: {{VALUE}}!important',
					
				),
			)
		);
		$this->add_control(
			'navigation_color',
			array(
				'label'     => __('Color', 'sawmall'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .owl-carousel .owl-nav button span' => 'color: {{VALUE}}!important',
				),
			)
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'sawmall_tab_nav_hover',
			[
				'label' => __( 'Hover', 'sawmall' ),
			]
		);
		$this->add_control(
            'navigation_border_hover_color',
            [
                'label' => __('Border Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .owl-carousel .owl-nav button:hover' => 'border-color: {{VALUE}}!important',
                ],
                'separator' => 'before',
			 ]
        );
		$this->add_control(
			'navigation_bg_hover_color',
			array(
				'label'     => __('Background Color', 'sawmall'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .owl-carousel .owl-nav button:hover:before' => 'background-color: {{VALUE}}!important',
					
				),
			)
		);
		$this->add_control(
			'navigation_hover_color',
			array(
				'label'     => __('Color', 'sawmall'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .owl-carousel .owl-nav button:hover span' => 'color: {{VALUE}}!important',
				),
			)
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		
		$this->end_controls_section();
		
		/******Dots Styling Start*******/
		
		$this->start_controls_section(
			'carousel_navigation_dots',
			[
				'label' => esc_html__('Navigation - Dots', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'dots_position_toggle',
			[
				'label' => __( 'Position', 'sawmall' ),
				'type' => Controls_Manager::POPOVER_TOGGLE,
				'label_off' => __( 'None', 'sawmall' ),
				'label_on' => __( 'Custom', 'sawmall' ),
				'return_value' => 'yes',
			]
		);
		$this->start_popover();
		$this->add_responsive_control(
			'dots_position_y',
			[
				'label' => __( 'Vertical', 'sawmall' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'condition' => [
					'dots_position_toggle' => 'yes'
				],
				'range' => [
					'px' => [
						'min' => -100,
						'max' => 500,
					],
					'%' => [
						'min' => -110,
						'max' => 110,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .owl-carousel .owl-dots' => 'top: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'dots_position_x',
			[
				'label' => __( 'Horizontal', 'sawmall' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'condition' => [
					'dots_position_toggle' => 'yes'
				],
				'range' => [
					'px' => [
						'min' => -100,
						'max' => 500,
					],
					'%' => [
						'min' => -110,
						'max' => 110,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .owl-carousel .owl-dots' => 'left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_popover();
		$this->add_control(
			'nav_dots_position',
			[
				'label' => esc_html__( 'Position', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'relative'  => esc_html__( 'Relative', 'textdomain' ),
					'absolute' => esc_html__( 'Absolute', 'textdomain' ),
					'fixed' => esc_html__( 'Fixed', 'textdomain' ),
				],
				'selectors' => [
					'{{WRAPPER}} .owl-carousel .owl-dots' => 'position: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'dots_nav_size',
			[
				'label' => __( 'Width', 'sawmall' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .owl-theme .owl-dots .owl-dot span' => 'width: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_control(
			'dots_nav_heigt_size',
			[
				'label' => __( 'Height', 'sawmall' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .owl-theme .owl-dots .owl-dot span' => 'height: {{SIZE}}{{UNIT}};'
				],
			]
		);
		$this->add_control(
            'dots_border_radius',
            [
                'label' => __('Border Radius', 'sawmall'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .owl-carousel .owl-dots button span' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
            ]
        );
		$this->start_controls_tabs( 'sawmall_tabs_dots' );
		
		$this->start_controls_tab(
			'sawmall_tab_dots_normal',
			[
				'label' => __( 'Normal', 'sawmall' ),
			]
		);
		$this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'dots_border_type',
                'selector' => '{{WRAPPER}} .owl-carousel .owl-dots button span',				
				'separator' => 'before',
            ]
        );
		$this->add_control(
			'dots_bg_color',
			array(
				'label'     => __('Background Color', 'sawmall'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .owl-carousel .owl-dots button span' => 'background-color: {{VALUE}}!important',
					
				),
			)
		);
		$this->end_controls_tab();
		$this->start_controls_tab(
			'sawmall_tab_dots_hover',
			[
				'label' => __( 'Hover', 'sawmall' ),
			]
		);
		$this->add_control(
            'dots_border_hover_color',
            [
                'label' => __('Border Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .owl-carousel .owl-dots button span:hover' => 'border-color: {{VALUE}}!important',
					'{{WRAPPER}} .owl-carousel .owl-dots button.active span' => 'border-color: {{VALUE}}!important',
                ],
                'separator' => 'before',
			 ]
        );
		$this->add_control(
			'dots_bg_hover_color',
			array(
				'label'     => __('Background Color', 'sawmall'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => array(
					'{{WRAPPER}} .owl-carousel .owl-dots button span:hover' => 'background-color: {{VALUE}}!important',
					'{{WRAPPER}} .owl-carousel .owl-dots button.active span' => 'background-color: {{VALUE}}!important',
				),
			)
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();		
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
		$items_show = $settings[ 'items_show' ];
		$image_item_gap = $settings[ 'image_item_gap' ];
		$autoplay_speed = $settings[ 'autoplay_speed' ];
		
		if($settings['infinite'] == 'yes'){
			$infiinite = true;
		}else{
			$infiinite = false;
		}

		if($settings['autoplay'] == 'yes'){
			$autoplay = true;
		}else{
			$autoplay = false;
		}

		if($settings['dots'] == 'yes'){
			$dots = true;
		}else{
			$dots = false;
		}

		if($settings['arrows'] == 'yes'){
			$arrows = true;
		} else{
			$arrows = false;
		}
		
		$changed_atts = array(
			'infinite'       => $infiinite,
			'autoplay'       => $autoplay,
			'autoplaySpeed'  => $autoplay_speed,
			'dots' 			 => $dots,
			'nav' 		 => $arrows,
			'item_gap' 	     => $image_item_gap,
			'item_show' 	 => $items_show
		);
		
		$slider_atts = 'data-slider';
		
		$this->add_render_attribute( 'slider_settings', $slider_atts , wp_json_encode( $changed_atts ) );
		
        $paged = sawmall_set($_POST, 'paged') ? esc_attr($_POST['paged']) : 1;

        $this->add_render_attribute('wrapper', 'class', 'templatepath-sawmall');
        $args = array(
            'post_type'      => 'sawmall_testimonials',
            'posts_per_page' => sawmall_set($settings, 'query_number'),
            'orderby'        => sawmall_set($settings, 'query_orderby'),
            'order'          => sawmall_set($settings, 'query_order'),
            'paged'         => $paged
        );
        if (sawmall_set($settings, 'query_category')) {
            $args['testimonials_cat'] = sawmall_set($settings, 'query_category');
        }
        $query = new \WP_Query($args);
        if ($query->have_posts()) {        
		?>
		
        <?php if( $layout === 'three' ): ?>
        
        <!-- Testimonial Section Three -->
        <section class="testimonial-section-three" <?php if($settings['bg_img']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"<?php endif; ?>>
            <div class="auto-container">
                <?php if($settings['title']): ?>
                <!-- Sec Title -->
                <div class="sec-title light centered">
                    <h2><?php echo wp_kses($settings['title'], $allowed_tags); ?></h2>
                    <div class="separate"></div>
                </div>
                <?php endif; ?>
                <div class="testimonial-carousel-two owl-carousel owl-theme <?php if(! $settings['dots'] == 'yes' ) echo 'owl-dots-none';?> <?php if( $settings['arrows'] == 'yes' ) echo 'owl-nav-style-one'; else echo 'owl-nav-none';?>" id="yt-testimonial-slider-v2" <?php $this->print_render_attribute_string( 'slider_settings' ); ?>>
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <!-- Testimonial Block Three -->
                    <div class="testimonial-block-three">
                        <div class="inner-box">
                            <div class="upper-box">
                                <div class="text"><?php echo sawmall_trim(get_the_content(), $settings['text_limit']); ?></div>
                                <div class="rating-outer">
                                    <div class="rating">
                                        <?php
										$ratting = get_post_meta( get_the_id(), 'testimonial_rating', true ); 
										for ($x = 1; $x <= 5; $x++) {
											if($x <= $ratting) echo '<span class="fa fa-star"></span>'; else echo '<span class="fa fa-star-o"></span>'; 
											}
										?>
                                    </div>
                                </div>
                            </div>
                            <div class="lower-box">
                                <div class="lower-inner">
                                    <?php if(has_post_thumbnail()): ?>
                                    <div class="author-image">
                                        <?php the_post_thumbnail('sawmall_120x120'); ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="designation"><?php echo(get_post_meta(get_the_id(), 'test_designation', true)); ?></div>
                                    <h3><?php the_title();?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile;?>    
                </div>
                
            </div>
        </section>
        <!-- End Testimonial Section Three -->
        
        <?php elseif( $layout === 'two' ): ?>
        
        <!-- Tesimonial Section Two -->
        <section class="testimonial-section-two">
            <div class="image-layer" <?php if($settings['bg_img']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"<?php endif; ?>></div>
            <div class="auto-container">
                <?php if($settings['title']): ?>
                <div class="sec-title light">
                    <h2><?php echo wp_kses($settings['title'], true); ?></h2>
                    <div class="separate"></div>
                </div>
                <?php endif; ?>
                <div class="row clearfix">
                    
                    <!-- Carousel Column -->
                    <div class="carousel-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            
                            <div class="testimonial-outer">
                
                                <!-- Client Testimonial Carousel -->
                                <div class="client-testimonial-carousel owl-carousel owl-theme testimonial-carousel <?php if(! $settings['dots'] == 'yes' ) echo 'owl-dots-none';?> <?php if( $settings['arrows'] == 'yes' ) echo 'owl-nav-style-one'; else echo 'owl-nav-none';?>" id="yt-testimonial-slider" <?php $this->print_render_attribute_string( 'slider_settings' ); ?>>
                                	<?php while ($query->have_posts()) : $query->the_post(); ?>
                                    <!-- Testimonial Block Two -->
                                    <div class="testimonial-block-two">
                                        <div class="inner-box">
                                            <div class="quote-icon">
                                                <span class="icon fa fa-quote-left"></span>
                                            </div>
                                            <div class="text"><?php echo sawmall_trim(get_the_content(), $settings['text_limit']); ?></div>
                                            <div class="author-info">
                                                <div class="author-name"><?php the_title();?></div>
                                                <div class="designation"><?php echo(get_post_meta(get_the_id(), 'test_designation', true)); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile;?>                               
                                </div>
                                
                                <!--Product Thumbs Carousel-->
                                <div class="client-thumb-outer">
                                    <div class="client-thumbs-carousel owl-carousel owl-theme">
                                        <?php while ($query->have_posts()) : $query->the_post(); ?>
                                        <?php if(has_post_thumbnail()): ?>
                                        <div class="thumb-item">
                                            <figure class="thumb-box"><?php the_post_thumbnail('sawmall_100x100'); ?></figure>
                                        </div>
                                        <?php endif;  endwhile;?>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                    <?php if($settings['form_title'] || $settings['contact_form_url']){ ?>
                    <!-- Form Column -->
                    <div class="form-column col-lg-6 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <h2><?php echo wp_kses($settings['form_title'], true); ?></h2>
                            
                            <!--Default Form-->
                            <div class="default-form">
                                <?php echo do_shortcode($settings['contact_form_url']); ?>
                            </div>
                            
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <!-- End Tesimonial Section Two -->
        
        <?php else: ?>
        
        <!-- Tesimonial Section -->
        <section class="testimonial-section" id="testimonials">
            <div class="auto-container">
                <?php if($settings['title']): ?>
                <div class="sec-title">
                    <h2><?php echo wp_kses($settings['title'], $allowed_tags); ?></h2>
                    <div class="separate"></div>
                </div>
                <?php endif; ?>
                <div class="clients-outer">
                
                    <!-- Client Testimonial Carousel -->
                    <div class="client-testimonial-carousel owl-carousel owl-theme <?php if(! $settings['dots'] == 'yes' ) echo 'owl-dots-none';?> <?php if( $settings['arrows'] == 'yes' ) echo 'owl-nav-style-one'; else echo 'owl-nav-none';?>" id="yt-testimonial-slider" <?php $this->print_render_attribute_string( 'slider_settings' ); ?>>
                    	<?php while ($query->have_posts()) : $query->the_post(); ?>
                        <!--Testimonial Block -->
                        <div class="testimonial-block">
                            <div class="inner-box">
                                <div class="row clearfix">
                                    
                                    <!-- Content Column -->
                                    <div class="content-column col-lg-7 col-md-12 col-sm-12">
                                        <div class="inner-column">
                                            <div class="quote-icon">
                                                <span class="icon fa fa-quote-left"></span>
                                            </div>
                                            <div class="text"><?php echo sawmall_trim(get_the_content(), $settings['text_limit']); ?></div>
                                            <div class="author-info">
                                                <div class="author-name"><?php the_title(); ?></div>
                                                <div class="designation"><?php echo(get_post_meta(get_the_id(), 'test_designation', true)); ?></div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <?php if(has_post_thumbnail()): ?>
                                    <!-- Image Column -->
                                    <div class="image-column col-lg-5 col-md-12 col-sm-12">
                                        <div class="inner-column">
                                            <div class="pattern-one"></div>
                                            <div class="pattern-two"></div>
                                            <div class="image">
                                                <?php the_post_thumbnail('sawmall_321x461'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                            </div>
                        </div>
                        <?php endwhile;?>
                    </div>
                    
                    <!--Product Thumbs Carousel-->
                    <div class="client-thumb-outer">
                        <div class="client-thumbs-carousel owl-carousel owl-theme">
                            <?php while ($query->have_posts()) : $query->the_post(); ?>
                            <?php if(has_post_thumbnail()): ?>
                            <div class="thumb-item">
                                <figure class="thumb-box"><?php the_post_thumbnail('sawmall_100x100'); ?></figure>
                            </div>
                            <?php endif; ?>
							<?php endwhile;?>
                        </div>
                    </div>
                    
                </div>
                
            </div>
        </section>
        <!-- End Clients Section -->
        
        <?php  endif; }
        wp_reset_postdata();
    }
}
