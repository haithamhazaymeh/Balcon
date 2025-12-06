<?php namespace SAWMALLPLUGIN\Element;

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
class About_Us extends Widget_Base {

    /**
     * Get widget name.
     * Retrieve button widget name.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget name.
     */
    public function get_name() {
        return 'sawmall_about_us';
    }

    /**
     * Get widget title.
     * Retrieve button widget title.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Sawmall About Us', 'sawmall' );
    }

    /**
     * Get widget icon.
     * Retrieve button widget icon.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget icon.
     */
    public function get_icon() {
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
    public function get_categories() {
        return [ 'sawmall' ];
    }

    /**
     * Register button widget controls.
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since  1.0.0
     * @access protected
     */
    protected function register_controls() {
        $this->start_controls_section(
            'about_us',
            [
                'label' => esc_html__( 'Sawmall About Us', 'sawmall' ),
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
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/about/about-01.png'
					],
				],
			]
		);
		$this->add_control(
            'bg_img',
            [
				'label' => __('BG Pattern Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
			]
        );
		$this->add_control(
            'experience_year',
            [
                'label'       => __('year of Experience', 'sawmall'),
                'type'        => Controls_Manager::TEXT,
				'label_block' => true,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter The year of Experience', 'sawmall'),
            ]
        );
		$this->add_control(
            'experience_title',
            [
                'label'       => __('Experience Title', 'sawmall'),
                'type'        => Controls_Manager::TEXT,
				'label_block' => true,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Experience Title', 'sawmall'),
            ]
        );
		$this->add_control(
            'experience_desc',
            [
                'label'       => __('Experience Description', 'sawmall'),
                'type'        => Controls_Manager::TEXT,
				'label_block' => true,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Experience Description', 'sawmall'),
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
            ]
        );
		$this->add_control(
            'text',
            [
                'label'       => __('Text', 'sawmall'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Text', 'sawmall'),
            ]
        );
		$this->add_control(
            'btn_title',
            [
                'label'       => __('Button Title', 'sawmall'),
				'label_block' => true,
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Button Title', 'sawmall'),
                'default'     => __('About Us', 'sawmall'),
            ]
        );
        $this->add_control(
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
            'signature_img',
            [
				'label' => __('Signature Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
			]
        );
		$this->add_control(
            'about_img',
            [
				'label' => __('About Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
			]
        );
		$this->add_control(
            'video_img',
            [
				'label' => __('Video Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
			]
        );
		$this->add_control(
            'video_link',
            [
                  'label' => __('Video Url', 'sawmall'),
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
            'phone_title',
            [
                'label'       => __('Phone Title', 'sawmall'),
				'label_block' => true,
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Phone Title', 'sawmall'),
                'default'     => __('Hotline', 'sawmall'),
            ]
        );
		$this->add_control(
            'phone_no',
            [
                'label'       => __('Phone Number', 'sawmall'),
				'label_block' => true,
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Phone Number', 'sawmall'),
                'default'     => __('+44 567 890123', 'sawmall'),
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
					'{{WRAPPER}} .experiance-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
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
					'{{WRAPPER}} .experiance-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					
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
					'{{WRAPPER}} .experiance-section
					',				
			]
		);
		$this->end_controls_section();
		
		/**Experience Info Style**/		
		$this->start_controls_section(
			'experience_info_style',
			[
				'label' => esc_html__('Experience Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'  =>  'one'
				]
			]
		);
		$this->add_control(
			'show_experience_year_style',
			[
				'label'       => __( 'ON/OFF Experience Year Style', 'sawmall' ),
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
                'name' => 'experience_year_typography',
                'label' => __('Experience Year Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .experiance-section .title-column .upper-box .number',
                'separator' => 'before',
				'condition'             => [
					'show_experience_year_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'experience_year_color',
            [
                'label' => __('Experience Year Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .title-column .upper-box .number' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_experience_year_style'    => 'yes',
				]
            ]
        );
		//Experience Title
		$this->add_control(
			'show_experience_title_style',
			[
				'label'       => __( 'ON/OFF Experience Title Style', 'sawmall' ),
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
                'name' => 'experience_title_typography',
                'label' => __('Experience Title Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .experiance-section .title-column .upper-box h3',
                'separator' => 'before',
				'condition'             => [
					'show_experience_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'experience_title_color',
            [
                'label' => __('Experience Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .title-column .upper-box h3' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_experience_title_style'    => 'yes',
				]
            ]
        );
		//Experience Designation
		$this->add_control(
			'show_experience_designation_style',
			[
				'label'       => __( 'ON/OFF Experience Designation Style', 'sawmall' ),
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
                'name' => 'experience_designation_typography',
                'label' => __('Experience Designation Typography', 'sawmall'),
                'selector' => 
					'{{WRAPPER}} .experiance-section .title-column .upper-box .upper-title',
                'separator' => 'before',
				'condition'             => [
					'show_experience_designation_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'experience_designation_color',
            [
                'label' => __('Experience Designation Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .title-column .upper-box .upper-title' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_experience_designation_style'    => 'yes',
				]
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
		
		//Content Style
		$this->start_controls_section(
			'content_style',
			[
				'label' => esc_html__('Content Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'  =>  'one'
				]
			]
		);
		$this->add_control(
			'show_content_style',
			[
				'label'       => __( 'ON/OFF Content Style', 'sawmall' ),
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
                'name' => 'content_typography',
                'label' => __('Content Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .experiance-section .title-column .inner-column .text',                 
                'separator' => 'before',
				'condition'             => [
					'show_content_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'content_color',
            [
                'label' => __('Content Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .title-column .inner-column .text' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_content_style'    => 'yes',
				]
            ]
        );
		$this->end_controls_section();
		
		/**Button Style**/
		$this->start_controls_section(
			'button_style',
			[
				'label' => esc_html__('Button Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'   => [ 'layout_control'  =>  'one' ]
			]
		);
		$this->start_controls_tabs( 'sawmall_tabs_btn' );
		
			$this->start_controls_tab(
				'sawmall_tab_btn_normal',
				[
					'label' => __( 'Normal', 'sawmall' ),
				]
			);
				$this->add_group_control(
					Group_Control_Background::get_type(),
					[
						'name' => 'btn_bgtype',
						'label' => __( 'Button Background', 'sawmall' ),
						'types' => [ 'classic', 'gradient' ],
						'selector' => 
							'{{WRAPPER}} .btn-style-two
							',				
					]
				);
				$this->add_responsive_control(
					'btn_width_size',
					[
						'label' => __( 'Width', 'sawmall' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => [ 'px', 'em', '%', 'custom' ],
						'range' => [
							'px' => [
								'min' => 0,
								'max' => 500,
							],
							'%' => [
								'min' => 0,
								'max' => 100,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .btn-style-two' => 'width: {{SIZE}}{{UNIT}};'
						],
					]
				);
				$this->add_responsive_control(
					'btn_height_size',
					[
						'label' => __( 'Height', 'sawmall' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => [ 'px', 'em', '%', 'custom' ],
						'range' => [
							'px' => [
								'min' => 0,
								'max' => 500,
							],
							'%' => [
								'min' => 0,
								'max' => 100,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .btn-style-two' => 'height: {{SIZE}}{{UNIT}};'
						],
					]
				);
				$this->add_responsive_control(
					'btn_padding',
					[
						'label'              => __( 'Padding', 'sawmall' ),
						'type'               => Controls_Manager::DIMENSIONS,
						'size_units'         => [ 'px', 'em', '%' ],
						'selectors'          => [
							'{{WRAPPER}} .btn-style-two' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
						],
						
						'frontend_available' => true,
					]
				);
				$this->add_group_control(
					Group_Control_Border::get_type(),
					[
						'name' => 'btn_border_type',
						'selector' => 
							'{{WRAPPER}} .btn-style-two
							',
											
						'separator' => 'before',
					]
				);
				$this->add_group_control(
					Group_Control_Box_Shadow::get_type(),
					[
						'name' => 'border_box_shadow',
						'selector' => 
							'{{WRAPPER}} .btn-style-two
							',				
						'separator' => 'before',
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
							'{{WRAPPER}} .btn-style-two' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);
				$this->add_group_control(
					Group_Control_Typography::get_type(),
					[
						'name' => 'btn_title_typography',
						'label' => __('Button Text Typography', 'sawmall'),
						'selector' => 
							'{{WRAPPER}} .btn-style-two
							',				
						'separator' => 'before',
					]
				);
				$this->add_control(
					'btn_title_color',
					[
						'label' => __('Button Text Color', 'sawmall'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .btn-style-two' => 'color: {{VALUE}}!important'
						],
						'separator' => 'before',
					]
				);
			$this->end_controls_tab();
			
			$this->start_controls_tab(
				'sawmall_tab_btn_hover',
				[
					'label' => __( 'Hover', 'sawmall' ),
				]
			);
			
				$this->add_group_control(
					Group_Control_Background::get_type(),
					[
						'name' => 'btn_hover_bg_bgtype',
						'label' => __( 'Button Hover Background', 'sawmall' ),
						'types' => [ 'classic', 'gradient' ],
						'selector' => 
							'{{WRAPPER}} .btn-style-two:hover:before
							',				
					]
				);
				$this->add_control(
					'btn_border_hover_color',
					[
						'label' => __('Button Border Hover Color', 'sawmall'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .btn-style-two:hover' => 'border-color: {{VALUE}}!important'
						],
						'separator' => 'before',
					]
				);
				$this->add_control(
					'btn_title_hover_color',
					[
						'label' => __('Button Text Hover Color', 'sawmall'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .btn-style-two:hover' => 'color: {{VALUE}}!important'
						],
						'separator' => 'before',
					]
				);
			
			$this->end_controls_tab();
			
		$this->end_controls_tabs();   
		$this->end_controls_section();
		
		//Phone Info Style
		$this->start_controls_section(
			'phone_info_style',
			[
				'label' => esc_html__('Phone Info Style Setting', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'  =>  'one'
				]
			]
		);
		//Phone Icon Style
		$this->add_control(
			'show_phone_icon_style',
			[
				'label'       => __( 'ON/OFF Phone Icon Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);
		$this->add_control(
            'phone_icon_color',
            [
                'label' => __('Phone Icon Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .video-column .info-box .icon' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_phone_icon_style'    => 'yes',
				]
            ]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'phone_icon_border_type',
				'selector' => 
					'{{WRAPPER}} .experiance-section .video-column .info-box .icon
					',
				'separator' => 'before',
				'condition'             => [
					'show_phone_icon_style'    => 'yes',
				],
			]
		);
		$this->add_control(
			'phone_icon_border_radius',
			[
				'label' => esc_html__('Border Radius', 'sawmall'),
				'type' => Controls_Manager::DIMENSIONS,
				'separator' => 'before',
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .experiance-section .video-column .info-box .icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'             => [
					'show_phone_icon_style'    => 'yes',
				],
			]
		);
		//Phone Title
		$this->add_control(
			'show_phone_title_style',
			[
				'label'       => __( 'ON/OFF Phone Title Style', 'sawmall' ),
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
                'name' => 'phone_title_typography',
                'label' => __('Phone Title Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .experiance-section .video-column .info-box h3',                 
                'separator' => 'before',
				'condition'             => [
					'show_phone_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'phone_title_color',
            [
                'label' => __('Phone Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .video-column .info-box h3' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_phone_title_style'    => 'yes',
				]
            ]
        );
		//Phone No Style
		$this->add_control(
			'show_phone_no_style',
			[
				'label'       => __( 'ON/OFF Phone NO Style', 'sawmall' ),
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
                'name' => 'phone_no_typography',
                'label' => __('Phone No Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .experiance-section .video-column .info-box .number',                 
                'separator' => 'before',
				'condition'             => [
					'show_phone_no_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'phone_no_color',
            [
                'label' => __('Phone No Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .experiance-section .video-column .info-box .number' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_phone_no_style'    => 'yes',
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
    protected function render() {
        $settings = $this->get_settings_for_display();
        $allowed_tags = wp_kses_allowed_html('post');
		$layout = $settings[ 'layout_control' ];
	?>
	
	<!-- Experiance Section -->
	<section class="experiance-section" id="about">
		<div class="pattern-layer" <?php if($settings['bg_img']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"></div><?php endif; ?>
		<div class="auto-container">
			<div class="row clearfix">
				
				<!-- Title Column -->
				<div class="title-column col-lg-6 col-md-12 col-sm-12">
					<div class="inner-column">
						<!-- Upper Box -->
						<div class="upper-box">
							<div class="upper-inner">
								<?php if($settings['experience_year']): ?><div class="number"><?php echo wp_kses($settings['experience_year'], true); ?></div><?php endif; ?>
								<?php if($settings['experience_title']): ?><h3><?php echo wp_kses($settings['experience_title'], true); ?></h3><?php endif; ?>
								<?php if($settings['experience_desc']): ?><div class="upper-title"><?php echo wp_kses($settings['experience_desc'], true); ?></div><?php endif; ?>
							</div>
						</div>
						<!-- Sec Title -->
						<div class="sec-title">
							<h2><?php echo wp_kses($settings['title'], true); ?></h2>
							<div class="separate"></div>
						</div>
						<div class="text"><?php echo wp_kses($settings['text'], true); ?></div>
						<div class="lower-box">
							<div class="clearfix">
								<?php if($settings['btn_title']): ?><a href="<?php echo esc_url($settings['btn_link']['url']); ?>" class="theme-btn btn-style-two"><span class="txt"><?php echo wp_kses($settings['btn_title'], true); ?></span></a><?php endif; ?>
								<?php if($settings['signature_img']['id']): ?><div class="signature"><img src="<?php echo esc_url(wp_get_attachment_url($settings['signature_img']['id'])); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" /></div><?php endif; ?>
							</div>
						</div>
					</div>
				</div>
				
				<!-- Video Column -->
				<div class="video-column col-lg-6 col-md-12 col-sm-12">
					<div class="inner-column">
						<div class="image">
							<?php if($settings['about_img']['id']): ?><img src="<?php echo esc_url(wp_get_attachment_url($settings['about_img']['id'])); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" /><?php endif; ?>
							<!--Video Box-->
							<div class="video-box wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms" <?php if($settings['video_img']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['video_img']['id'])); ?>)"><?php endif; ?>
								<?php if($settings['video_img']['id']): ?>
								<figure class="video-image">
									<img src="<?php echo esc_url(wp_get_attachment_url($settings['video_img']['id'])); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>">
								</figure>
								<?php endif; ?>
								<?php if($settings['video_link']): ?><a href="<?php echo esc_url($settings['video_link']['url']); ?>" class="lightbox-image overlay-box"><span class="flaticon-play-arrow"><i class="ripple"></i></span></a><?php endif; ?>
							</div>
						</div>
						<?php if($settings['phone_title']): ?>
						<!-- Info Box -->
						<div class="info-box">
							<div class="info-inner">
								<div class="icon flaticon-call"></div>
								<h3><?php echo wp_kses($settings['phone_title'], true); ?></h3>
								<div class="number"><?php echo wp_kses($settings['phone_no'], true); ?></div>
							</div>
						</div>
						<?php endif; ?>
					</div>
				</div>
				
			</div>
		</div>
	</section>
	<!-- End Experiance Section -->
	
	<?php
    }
}
