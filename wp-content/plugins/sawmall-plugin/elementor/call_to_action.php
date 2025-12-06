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
class Call_To_Action extends Widget_Base {

    /**
     * Get widget name.
     * Retrieve button widget name.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget name.
     */
    public function get_name() {
        return 'sawmall_call_to_action';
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
        return esc_html__( 'Sawmall Call To Action', 'sawmall' );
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
            'call_to_action',
            [
                'label' => esc_html__( 'Sawmall Call To Action', 'sawmall' ),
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
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/cta/cta-01.png'
					],
					'two' => [
						'label' => esc_html__('Layout 2', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/cta/cta-02.png'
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
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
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
					'layout_control'  =>  ['one', 'two']
				]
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
				'condition'             => [
					'layout_control'  =>  'one'
				]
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
                'default'     => __('Get A Quote', 'sawmall'),
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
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
				  'condition'             => [
					'layout_control'  =>  ['one', 'two']
				  ]
			  ]
        );
		$this->add_control(
            'avatar_img',
            [
				'label' => __('avatar Image', 'sawmall'),
				'type' => Controls_Manager::MEDIA,
				'default' => ['url' => Utils::get_placeholder_image_src(),],
				'condition'             => [
					'layout_control'  =>  'one'
				]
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
					'{{WRAPPER}} .call-to-action-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .call-to-action-section-two' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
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
					'{{WRAPPER}} .call-to-action-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .call-to-action-section-two' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
					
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
				'types' => [ 'classic', 'gradient' ],
				'selector' => 
					'{{WRAPPER}} .call-to-action-section:before,
					 {{WRAPPER}} .call-to-action-section-two .btn-column:before
					',				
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
					'layout_control'  =>  ['one', 'two']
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
                    '{{WRAPPER}} .call-to-action-section .content h2,
					 {{WRAPPER}} .call-to-action-section-two .title-column h2
					',                 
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
                    '{{WRAPPER}} .call-to-action-section .content h2' => 'color: {{VALUE}}',
					'{{WRAPPER}} .call-to-action-section-two .title-column h2' => 'color: {{VALUE}}'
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
                    '{{WRAPPER}} .call-to-action-section .content .text',                 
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
                    '{{WRAPPER}} .call-to-action-section .content .text' => 'color: {{VALUE}}'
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
				'condition'             => [
					'layout_control'  =>  ['one', 'two']
				]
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
							'{{WRAPPER}} .btn-style-three,
							 {{WRAPPER}} .btn-style-four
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
							'{{WRAPPER}} .btn-style-three' => 'width: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .btn-style-four' => 'width: {{SIZE}}{{UNIT}};'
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
							'{{WRAPPER}} .btn-style-three' => 'height: {{SIZE}}{{UNIT}};',
							'{{WRAPPER}} .btn-style-four' => 'height: {{SIZE}}{{UNIT}};'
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
							'{{WRAPPER}} .btn-style-three' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							'{{WRAPPER}} .btn-style-four' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
						],
						
						'frontend_available' => true,
					]
				);
				$this->add_group_control(
					Group_Control_Border::get_type(),
					[
						'name' => 'btn_border_type',
						'selector' => 
							'{{WRAPPER}} .btn-style-three,
							 {{WRAPPER}} .btn-style-four
							',
											
						'separator' => 'before',
					]
				);
				$this->add_group_control(
					Group_Control_Box_Shadow::get_type(),
					[
						'name' => 'border_box_shadow',
						'selector' => 
							'{{WRAPPER}} .btn-style-three,
							 {{WRAPPER}} .btn-style-four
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
							'{{WRAPPER}} .btn-style-three' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
							'{{WRAPPER}} .btn-style-four' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
						],
					]
				);
				$this->add_group_control(
					Group_Control_Typography::get_type(),
					[
						'name' => 'btn_title_typography',
						'label' => __('Button Text Typography', 'sawmall'),
						'selector' => 
							'{{WRAPPER}} .btn-style-three,
							 {{WRAPPER}} .btn-style-four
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
							'{{WRAPPER}} .btn-style-three' => 'color: {{VALUE}}!important',
							'{{WRAPPER}} .btn-style-four' => 'color: {{VALUE}}!important'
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
							'{{WRAPPER}} .btn-style-three:hover:before,
							 {{WRAPPER}} .btn-style-four:hover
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
							'{{WRAPPER}} .btn-style-three:hover' => 'border-color: {{VALUE}}!important',
							'{{WRAPPER}} .btn-style-four:hover' => 'border-color: {{VALUE}}!important'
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
							'{{WRAPPER}} .btn-style-three:hover' => 'color: {{VALUE}}!important',
							'{{WRAPPER}} .btn-style-four:hover' => 'color: {{VALUE}}!important'
						],
						'separator' => 'before',
					]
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
    protected function render() {
        $settings = $this->get_settings_for_display();
        $allowed_tags = wp_kses_allowed_html('post');
		$layout = $settings[ 'layout_control' ];
	?>
	<?php if( $layout === 'two' ): ?>
    
    <!-- Call To Action Two Section -->
    <section class="call-to-action-section-two" <?php if($settings['bg_img']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"<?php endif; ?>>
        <div class="auto-container">
            <div class="row clearfix">
                <?php if($settings['title']){ ?>
                <!-- Title Column -->
                <div class="title-column col-lg-7 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <h3><?php echo wp_kses($settings['title'], true); ?></h3>
                    </div>
                </div>
                <?php } ?>
                
				<?php if($settings['btn_link']['url']): ?>
                <!-- Button Column -->
                <div class="btn-column col-lg-5 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <a href="<?php echo esc_url($settings['btn_link']['url']); ?>" class="theme-btn btn-style-four"><span class="txt"><?php echo wp_kses($settings['btn_title'], true); ?></span></a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <!-- End Call To Action Two Section -->
    
    <?php else: ?>
    
	<!-- Call To Action Section -->
	<section class="call-to-action-section" <?php if($settings['bg_img']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"<?php endif; ?>>
		<div class="auto-container">
			<div class="content">
				<h2><?php echo wp_kses($settings['title'], true); ?></h2>
				<div class="text"><?php echo wp_kses($settings['text'], true); ?></div>
				<a href="<?php echo esc_url($settings['btn_link']['url']); ?>" class="theme-btn btn-style-three"><span class="txt"><?php echo wp_kses($settings['btn_title'], true); ?></span></a>
				<?php if($settings['avatar_img']['id']): ?>
				<div class="image wow slideInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
					<img src="<?php echo esc_url(wp_get_attachment_url($settings['avatar_img']['id'])); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" />
				</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<!-- End Call To Action Section -->
	
	<?php endif;
    }
}
