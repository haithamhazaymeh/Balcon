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
class Pricing_Plan extends Widget_Base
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
        return 'sawmall_pricing_plan';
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
        return esc_html__('Sawmall Pricing Plan', 'sawmall');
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
		wp_register_script( 'price-tab', YT_URL . 'assets/js/pricing-tab.js', [ 'elementor-frontend' ], '1.0.0', true );
		return [ 'price-tab' ];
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
            'pricing_plan',
            [
                'label' => esc_html__('General', 'sawmall'),
				'tab' => Controls_Manager::TAB_LAYOUT,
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
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/pricing/pricing-plan-01.png'
					],
					'two' => [
						'label' => esc_html__('Layout 2', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/pricing/pricing-plan-02.png'
					],
				],
			]
		);
        $this->add_control(
            'bg_img',
            [
				'label' => __('Background Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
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
                'placeholder' => __('Enter your Title', 'sawmall')
            ]
        );
		
		$this->end_controls_section();
		
		$this->start_controls_section(
			'monthly_table',
			[
				'label' => esc_html__( 'Monthly Table', 'sawmall' ),
				'tab' => Controls_Manager::TAB_LAYOUT,
			]
		);
		
		$this->add_control(
            'monthly_btn_title',
            [
                'label'       => __('Monthly Button Title', 'sawmall'),
				'label_block' => true,
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Monthly Button Title', 'sawmall'),
                'default'     => __('Monthly', 'sawmall'),
            ]
        );
        //Monthly Plan Table		
		$repeater = new Repeater();	
		$repeater->add_control(
            'bg_image',
            [
				'label' => __('Background Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
			]
        );
		$repeater->add_control(
			'plan_title',
			[
				'label'       => __( 'Plan Title', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Plan Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'price',
			[
				'label'       => __( 'Price', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'duration',
			[
				'label'       => __( 'Duration', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Duration', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'features_list',
			[
				'label'       => __( 'Feature List', 'sawmall' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Feature List', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'btn_title',
			[
				'label'       => __( 'Button Title', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Button Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
            'btn_link',
            [
                  'label' => __('Button Url', 'sawmall'),
                  'type' => Controls_Manager::URL,
                  'placeholder' => __('https://your-link.com', 'plugin-domain'),
                  'show_external' => true,
                  'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                  ],
			  ]
        );
		$this->add_control(
			'monthly',
			[
				'label'                 => __('Add Monthly Plan', 'sawmall'),
				'type'                  => Controls_Manager::REPEATER,
				'fields'                => $repeater->get_controls(),
			]
		);
		$this->end_controls_section();
		
		$this->start_controls_section(
			'yearly_table',
			[
				'label' => esc_html__( 'Yearly Table', 'sawmall' ),
				'tab' => Controls_Manager::TAB_LAYOUT,
			]
		);
        $this->add_control(
            'yearly_btn_title',
            [
                'label'       => __('Yearly Button Title', 'sawmall'),
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Yearly Button Title', 'sawmall'),
                'default'     => __('Yearly', 'sawmall'),
				'label_block' => true,
            ]
        );
        //Our Feature Table		
		$repeater = new Repeater();	
		$repeater->add_control(
            'bg_image2',
            [
				'label' => __('Background Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
			]
        );
		$repeater->add_control(
			'plan_title1',
			[
				'label'       => __( 'Plan Title', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Plan Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'price1',
			[
				'label'       => __( 'Price', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'duration1',
			[
				'label'       => __( 'Duration', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,

				],
				'placeholder' => __( 'Enter your Duration', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'features_list1',
			[
				'label'       => __( 'Feature List', 'sawmall' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Feature List', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'btn_title1',
			[
				'label'       => __( 'Button Title', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Button Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
            'btn_link1',
            [
                  'label' => __('Button Url', 'sawmall'),
                  'type' => Controls_Manager::URL,
                  'placeholder' => __('https://your-link.com', 'plugin-domain'),
                  'show_external' => true,
                  'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                  ],
			  ]
        );
		$this->add_control(
			'yearly',
			[
				'label'                 => __('Add Yearly Plan', 'sawmall'),
				'type'                  => Controls_Manager::REPEATER,
				'fields'                => $repeater->get_controls(),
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
				'label' => esc_html__('Sawmall Layout Setting', 'sawmall'),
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
					'{{WRAPPER}} .pricing-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .pricing-page-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .pricing-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .pricing-page-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					
				],
				'frontend_available' => true,
			]
		);
		$this->end_controls_section();
		
		/**Title Style**/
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
                    '{{WRAPPER}} .sec-title h2' => 'color: {{VALUE}}'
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
		
		/**Price Section Style**/
		$this->start_controls_section(
			'price_style',
			[
				'label' => esc_html__('Price Section Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		//Table Border
		$this->add_control(
			'show_table_border_style',
			[
				'label'       => __( 'ON/OFF Table Border Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'layout_control'  =>  'one'
				]
			]
		);
		$this->add_control(
            'table_border_color',
            [
                'label' => __('Table Border Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .price-block .inner-box' => 'border-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_table_border_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'table_bg_hover_color',
            [
                'label' => __('Table BG Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .price-block .inner-box:before' => 'background-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_table_border_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'table_border_hover_color',
            [
                'label' => __('Table Border Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .price-block .inner-box:hover' => 'border-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_table_border_style'    => 'yes',
				]
            ]
        );
		//Price Title
		$this->add_control(
			'show_price_title_style',
			[
				'label'       => __( 'ON/OFF Price Title Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
			]
		);	
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_title_typography',
                'label' => __('Title Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .price-block .inner-box .title,
					 {{WRAPPER}} .price-block-two .inner-box .title
					',                 
                'separator' => 'before',
				'condition'             => [
					'show_price_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'price_title_color',
            [
                'label' => __('Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .price-block .inner-box .title' => 'color: {{VALUE}}',
					'{{WRAPPER}} .price-block-two .inner-box .title' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_price_title_style'    => 'yes',
				]
            ]
        );
		//Price
		$this->add_control(
			'show_price_amount_style',
			[
				'label'       => __( 'ON/OFF  Price Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
			]
		);	
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_amount_typography',
                'label' => __('Price Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .inner-box .price',                 
                'separator' => 'before',
				'condition'             => [
					'show_price_amount_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'price_amount_color',
            [
                'label' => __('Price Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .inner-box .price' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_price_amount_style'    => 'yes',
				]
            ]
        );
		
		//Discount Text
		$this->add_control(
			'show_price_disc_style',
			[
				'label'       => __( 'ON/OFF Duration Text Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
			]
		);	
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_disc_typography',
                'label' => __('Duration Text Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .inner-box .month',                 
                'separator' => 'before',
				'condition'             => [
					'show_price_disc_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'price_disc_color',
            [
                'label' => __('Duration Text Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .inner-box .month' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_price_disc_style'    => 'yes',
				]
            ]
        );
		
		//Price Feature List
		$this->add_control(
			'show_price_list_style',
			[
				'label'       => __( 'ON/OFF  Feature List Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
			]
		);
		$this->add_control(
            'price_lis_icon_color',
            [
                'label' => __('Feature List Icon Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .inner-box .price-list li:before' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_price_list_style'    => 'yes',
				]
            ]
        );
		$this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'price_list_typography',
                'label' => __('Feature List Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .inner-box .price-list li',                 
                'separator' => 'before',
				'condition'             => [
					'show_price_list_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'price_list_color',
            [
                'label' => __('Feature List Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .inner-box .price-list li' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_price_list_style'    => 'yes',
				]
            ]
        );
		//Button Style
		$this->add_control(
			'show_btn_style',
			[
				'label'       => __( 'ON/OFF Button Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
			]
		);	
		$this->add_control(
			'yt_btn_background',
			[
				'label'                 => __( 'Button Background', 'sawmall' ),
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
				'label' => __( 'Button Background', 'sawmall' ),
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => 
					'{{WRAPPER}} .start-btn',				
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_control(
			'hover_background',
			[
				'label'                 => __( 'Button Hover Background', 'sawmall' ),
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
				'label' => __( 'Button Hover Background', 'sawmall' ),
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => 
					'{{WRAPPER}} .start-btn:hover',				
				'condition'             => [
					'show_btn_style'    => 'yes',
				]
			]
		);
		$this->add_control(
			'show_border_radius',
			[
				'label'       => __( 'ON/OFF Button Radius Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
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
                'label' => esc_html__('Border Radius', 'sawmall'),
                'type' => Controls_Manager::DIMENSIONS,
                'separator' => 'before',
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} .start-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
				'condition'             => [
					'show_border_radius'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'show_border_type',
			[
				'label'       => __( 'ON/OFF Border Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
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
                'selector' => 
					'{{WRAPPER}} .start-btn',				
				'separator' => 'before',
				'condition'             => [
					'show_border_type'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'btn_border_hover_color',
            [
                'label' => __('Button Border Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .start-btn:hover' => 'border-color: {{VALUE}}!important',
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
				'label'       => __( 'ON/OFF Box Shadow Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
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
					'{{WRAPPER}} .start-btn',				
				'separator' => 'before',
				'condition'             => [
					'show_box_shadow'    => 'yes',
				]
            ]
        );
		$this->add_control(
			'show_btn_padding',
			[
				'label'       => __( 'ON/OFF Padding Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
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
                'label'              => __( 'Padding', 'sawmall' ),
                'type'               => Controls_Manager::DIMENSIONS,
                'size_units'         => [ 'px', 'em', '%' ],
                'selectors'          => [
                    '{{WRAPPER}} .start-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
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
				'label'       => __( 'ON/OFF Typography and Color Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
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
                'label' => __('Button Text Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .start-btn',				
                'separator' => 'before',
				'condition'             => [
					'show_typo_color'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'btn_title_color',
            [
                'label' => __('Button Text Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .start-btn' => 'color: {{VALUE}}!important',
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
                'label' => __('Button Text Hover Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .start-btn:hover' => 'color: {{VALUE}}!important',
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
	?>
	
    <?php if( $layout === 'two' ): ?>
    
    <!-- Pricing Page Section -->
    <section class="pricing-page-section">
        <div class="auto-container">
            
            <div class="pricing-tabs tabs-box">
                    
                <!--Title Column-->
                <div class="title-column">
                    
                    <!--Tab Btns-->
                    <ul class="tab-buttons clearfix">
                        <li data-tab="#prod-monthly" class="tab-btn active-btn"><?php echo wp_kses($settings['monthly_btn_title'], $allowed_tags); ?></li>
                        <li data-tab="#prod-yearly" class="tab-btn"><?php echo wp_kses($settings['yearly_btn_title'], $allowed_tags); ?></li>
                    </ul>						
                    
                </div>
                    
                <!--Tabs Container-->
                <div class="tabs-content">
                    
                    <!--Tab-->
                    <div class="tab active-tab" id="prod-monthly">
                        <div class="content">
                            <div class="row clearfix">
                                <?php foreach ($settings['monthly'] as $key => $item):?>
                                <!-- Price Block -->
                                <div class="price-block-two col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box" <?php if($item['bg_image']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($item['bg_image']['id'])); ?>)"<?php endif; ?>>
                                        <div class="upper-box">
                                            <div class="title"><?php echo wp_kses($item['plan_title'], true); ?></div>
                                            <div class="price"><?php echo wp_kses($item['price'], true); ?></div>
                                            <div class="month"><?php echo wp_kses($item['duration'], true); ?></div>
                                        </div>
                                        <?php $features_list = $item['features_list'];
                                           if(!empty($features_list)){
                                            $features_list = explode("\n", ($features_list)); 
                                        ?>
                                        <ul class="price-list">
                                            <?php foreach($features_list as $features): ?>
                                            <li>
                                                <?php echo wp_kses($features, true); ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php } ?>
                                        <?php if($item['btn_link']['url']): ?>
                                        <div class="btn-box">
                                            <a href="<?php echo esc_url($item['btn_link']['url']); ?>" class="theme-btn start-btn"><?php echo wp_kses($item['btn_title'], true); ?></a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!--Tab-->
                    <div class="tab" id="prod-yearly">
                        <div class="content">
                            <div class="row clearfix">
                                <?php foreach ($settings['yearly'] as $keys => $items):?>
                                <!-- Price Block -->
                                <div class="price-block-two col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box" <?php if($items['bg_image2']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($items['bg_image2']['id'])); ?>)"<?php endif; ?>>
                                        <div class="upper-box">
                                            <div class="title"><?php echo wp_kses($items['plan_title1'], true); ?></div>
                                            <div class="price"><?php echo wp_kses($items['price1'], true); ?></div>
                                            <div class="month"><?php echo wp_kses($items['duration1'], true); ?></div>
                                        </div>
                                        <?php $features_list1 = $items['features_list1'];
                                           if(!empty($features_list1)){
                                            $features_list1 = explode("\n", ($features_list1)); 
                                        ?>
                                        <ul class="price-list">
                                            <?php foreach($features_list1 as $features1): ?>
                                            <li>
                                                <?php echo wp_kses($features1, true); ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php } ?>
                                        <?php if($items['btn_link1']['url']): ?>
                                        <div class="btn-box">
                                            <a href="<?php echo esc_url($items['btn_link1']['url']); ?>" class="theme-btn start-btn"><?php echo wp_kses($items['btn_title1'], true); ?></a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </section>
    <!-- End Pricing Page Section -->
    
    <?php else: ?>
    
    <!-- Pricing Section -->
    <section class="pricing-section" <?php if($settings['bg_img']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"<?php endif; ?>>
        <div class="auto-container">
            <?php if($settings['title']): ?>
            <!-- Sec Title -->
            <div class="sec-title light centered">
                <h2><?php echo wp_kses($settings['title'], $allowed_tags); ?></h2>
                <div class="separate"></div>
            </div>
            <?php endif; ?>
            <div class="pricing-tabs tabs-box">
                    
                <!--Tabs Container-->
                <div class="tabs-content">
                    
                    <!--Tab-->
                    <div class="tab active-tab" id="prod-monthly">
                        <div class="content">
                            <div class="row clearfix">
                                <?php foreach ($settings['monthly'] as $key => $item):?>
                                <!-- Price Block -->
                                <div class="price-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="upper-box">
                                            <div class="title"><?php echo wp_kses($item['plan_title'], true); ?></div>
                                            <div class="price"><?php echo wp_kses($item['price'], true); ?></div>
                                            <div class="month"><?php echo wp_kses($item['duration'], true); ?></div>
                                        </div>
                                        <?php $features_list = $item['features_list'];
                                           if(!empty($features_list)){
                                            $features_list = explode("\n", ($features_list)); 
                                        ?>
                                        <ul class="price-list">
                                            <?php foreach($features_list as $features): ?>
                                            <li>
                                                <?php echo wp_kses($features, true); ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php } ?>
                                        <div class="btn-box">
                                            <a href="<?php echo esc_url($item['btn_link']['url']); ?>" class="theme-btn start-btn"><?php echo wp_kses($item['btn_title'], true); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!--Tab-->
                    <div class="tab" id="prod-yearly">
                        <div class="content">
                            <div class="row clearfix">
                                <?php foreach ($settings['yearly'] as $keys => $items):?>
                                <!-- Price Block -->
                                <div class="price-block col-lg-4 col-md-6 col-sm-12">
                                    <div class="inner-box">
                                        <div class="upper-box">
                                            <div class="title"><?php echo wp_kses($items['plan_title1'], true); ?></div>
                                            <div class="price"><?php echo wp_kses($items['price1'], true); ?></div>
                                            <div class="month"><?php echo wp_kses($items['duration1'], true); ?></div>
                                        </div>
                                        <?php $features_list1 = $items['features_list1'];
                                           if(!empty($features_list1)){
                                            $features_list1 = explode("\n", ($features_list1)); 
                                        ?>
                                        <ul class="price-list">
                                            <?php foreach($features_list1 as $features1): ?>
                                            <li>
                                                <?php echo wp_kses($features1, true); ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php } ?>
                                        <div class="btn-box">
                                            <a href="<?php echo esc_url($items['btn_link1']['url']); ?>" class="theme-btn start-btn"><?php echo wp_kses($items['btn_title1'], true); ?></a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <!--Title Column-->
                <div class="title-column">
                    
                    <!--Tab Btns-->
                    <ul class="tab-buttons clearfix">
                        <li data-tab="#prod-monthly" class="tab-btn active-btn"><?php echo wp_kses($settings['monthly_btn_title'], $allowed_tags); ?></li>
                        <li data-tab="#prod-yearly" class="tab-btn"><?php echo wp_kses($settings['yearly_btn_title'], $allowed_tags); ?></li>
                    </ul>						
                    
                </div>
                
            </div>
        </div>
    </section>
    <!-- End Pricing Section -->
    
    <?php endif; 
    }
}
