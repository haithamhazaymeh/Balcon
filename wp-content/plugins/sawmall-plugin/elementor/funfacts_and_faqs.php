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
class Funfacts_And_Faqs extends Widget_Base {

    /**
     * Get widget name.
     * Retrieve button widget name.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget name.
     */
    public function get_name() {
        return 'sawmall_funfacts_and_faqs';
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
        return esc_html__( 'Sawmall Funfacts and Faqs', 'sawmall' );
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
	
	public function get_script_depends() {
		wp_register_script( 'counter', YT_URL . 'assets/js/funfact-counter.js', [ 'elementor-frontend' ], '1.0.0', true );
		return [ 'counter' ];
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
            'funfacts_and_faqs',
            [
                'label' => esc_html__( 'Sawmall Funfacts and Faqs', 'sawmall' ),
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
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/faqs/faq-01.png'
					],
					'two' => [
						'label' => esc_html__('Layout 1', 'sawmall' ),
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/faqs/funfact-01.png'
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
				'condition'             => [
					'layout_control'    => ['one', 'two']
				]
			]
        );
		//Our Feature Table		
		$repeater = new Repeater();		
		$repeater->add_control(
			'counter_start',
			[
				'label'       => __( 'Counter Start', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Counter Start', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'counter_stop',
			[
				'label'       => __( 'Counter Stop', 'sawmall' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Counter Stop', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'alphabet_letter',
			[
				'label'       => __( 'Alphabet Letter', 'sawmall' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Alphabet Letter', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'title',
			[
				'label'       => __( 'Title', 'sawmall' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Title', 'sawmall' ),
			]
		);
		$this->add_control(
			'funfact',
			[
				'label'                 => __('Add Funfact Item', 'sawmall'),
				'type'                  => Controls_Manager::REPEATER,
				'fields'                => $repeater->get_controls(),
				'condition'   => [ 'layout_control' => ['one', 'two'] ]
			]
		);
		
		//Faqs Title
		$this->add_control(
            'title1',
            [
                'label'       => __('Title', 'sawmall'),
                'type'        => Controls_Manager::TEXTAREA,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your title', 'sawmall'),
				'condition'             => [
					'layout_control'    => 'one',
				]
            ]
        );
		//Accordion
		$repeater = new Repeater();		
		$repeater->add_control(
			'acc_title',
			[
				'label'       => __( 'Accordion Title', 'sawmall' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Accordion Title', 'sawmall' ),
			]
		);
		$repeater->add_control(
			'acc_text',
			[
				'label'       => __( 'Accordion Text', 'sawmall' ),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Accordion Text', 'sawmall' ),
			]
		);
		$this->add_control(
			'accordion',
			[
				'label'                 => __('Add Accordion Item', 'sawmall'),
				'type'                  => Controls_Manager::REPEATER,
				'fields'                => $repeater->get_controls(),
				'condition'   => [ 'layout_control' => 'one' ]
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
				'label' => esc_html__('Volia Layout Setting', 'sawmall'),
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
					'{{WRAPPER}} .default-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .fact-counter-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .default-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .fact-counter-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'label' => __( 'Section Background', 'sawmall' ),
				'types' => [ 'classic', 'gradient', 'video' ],
				'selector' => 
					'{{WRAPPER}} .default-section .accordian-column,
					 {{WRAPPER}} .fact-counter-section
					',				
			]
		);
		$this->end_controls_section();
		
		
		/**LOOP Item Style**/
		$this->start_controls_section(
			'counter_style',
			[
				'label' => esc_html__('Funfact Style Settings', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'    => ['one', 'two']
				]
			]
		);
		$this->add_control(
			'show_loop_counter_style',
			[
				'label'       => __( 'ON/OFF Loop Counter Style', 'sawmall' ),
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
                'name' => 'loop_counter_typography',
                'label' => __('Loop Counter Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .fact-counter .column .inner .count-outer',               
                'separator' => 'before',
				'condition'             => [
					'show_loop_counter_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_counter_color',
            [
                'label' => __('Loop Counter Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .fact-counter .column .inner .count-outer' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_counter_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_counter_border_color',
            [
                'label' => __('Loop Counter Border Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .fact-counter .column .inner .count-outer:before' => 'background-color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_counter_style'    => 'yes',
					'layout_control'    => 'one'
				]
            ]
        );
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
                'label' => __('Loop Title Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .fact-counter .column .inner .counter-title',               
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_title_color',
            [
                'label' => __('Loop Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .fact-counter .column .inner .counter-title' => 'color: {{VALUE}}',
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_title_style'    => 'yes',
				]
            ]
        );
		$this->end_controls_section();
		
		/**Faqs Title Style**/
		$this->start_controls_section(
			'title_style',
			[
				'label' => esc_html__('Title Style Settings', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'    => 'one',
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
		
		/**Accordion Item Style Style**/
		$this->start_controls_section(
			'loop_item_style',
			[
				'label' => esc_html__('Accordion Item Style Settings', 'sawmall'),
				'tab'   => Controls_Manager::TAB_STYLE,
				'condition'             => [
					'layout_control'    => 'one',
				]
			]
		);
		//Plus Icon
		$this->add_control(
			'show_loop_plus_icon_style',
			[
				'label'       => __( 'ON/OFF Loop Icon Style', 'sawmall' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'sawmall' ),
				'label_off' => esc_html__( 'Hide', 'sawmall' ),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);	
		$this->add_control(
            'loop_icon_bg_color',
            [
                'label' => __('Loop Icon BG Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .icon-outer .icon' => 'background-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_plus_icon_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_icon_color',
            [
                'label' => __('Loop Icon Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .icon-outer .icon' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_plus_icon_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_icon_active_bg_color',
            [
                'label' => __('Loop Icon Active BG Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .acc-btn.active .icon-outer .icon-minus' => 'background-color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_plus_icon_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'loop_icon_active_color',
            [
                'label' => __('Loop Icon Active Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .acc-btn.active .icon-outer .icon-minus' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_plus_icon_style'    => 'yes',
				]
            ]
        );
		//Accordion Title
		$this->add_control(
			'show_accordion_title_style',
			[
				'label'       => __( 'ON/OFF Accordion Title Style', 'sawmall' ),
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
                'name' => 'accordion_title_typography',
                'label' => __('Accordion Title Typography', 'sawmall'),
                'selector' => 
                    '{{WRAPPER}} .accordion-box .block .acc-btn',                 
                'separator' => 'before',
				'condition'             => [
					'show_accordion_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'accordion_title_color',
            [
                'label' => __('Accordion Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .acc-btn' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_accordion_title_style'    => 'yes',
				]
            ]
        );
		$this->add_control(
            'accordion_active_title_color',
            [
                'label' => __('Accordion Active Title Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .acc-btn.active' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_accordion_title_style'    => 'yes',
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
                    '{{WRAPPER}} .accordion-box .block .content .text',                 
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
                    '{{WRAPPER}} .accordion-box .block .content .text' => 'color: {{VALUE}}'
                ],
                'separator' => 'before',
				'condition'             => [
					'show_loop_content_style'    => 'yes',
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
	
    <?php if( $layout === 'two' ): ?>
    
    <!--Fun Facts Section-->
    <div class="fact-counter-section">
        <div class="fact-counter">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="image-layer" <?php if($settings['bg_img']['id']): ?>style="background-image:url(<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>)"<?php endif; ?>></div>
                    
                    <div class="row clearfix">
                        <?php foreach( $settings['funfact'] as $key => $item ): ?>
                        <!--Column-->
                        <div class="column counter-column col-md-3 col-sm-6 col-xs-12">
                            <div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="content">
                                    <div class="icon flaticon-robot-arm"></div>
                                    <div class="count-outer count-box">
                                        <span class="count-text" data-speed="2500" data-stop="<?php echo wp_kses($item['counter_stop'], true); ?>"><?php echo wp_kses($item['counter_start'], true); ?></span><?php echo wp_kses($item['alphabet_letter'], true); ?>
                                    </div>
                                    <h4 class="counter-title"><?php echo wp_kses($item['title'], true); ?></h4>
                                </div>
                            </div>
                        </div>
                        <?php endforeach;?>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <!--End Fun Facts Section-->
	
    <?php else: ?>
    <!-- Default Section -->
	<section class="default-section margin-top">
		<div class="outer-container">
			<div class="clearfix">
				
				<!-- Counter Column -->
				<div class="counter-column">
					<div class="image-layer" <?php if ( $settings['bg_img']['id'] ) : ?>style="background-image:url('<?php echo esc_url(wp_get_attachment_url($settings['bg_img']['id'])); ?>')"<?php endif; ?>></div>
					<div class="inner-column">
						
						<!-- Fact Counter -->
						<div class="fact-counter">
							<div class="row clearfix">
								<?php foreach( $settings['funfact'] as $key => $item ): ?>
								<!--Column-->
								<div class="column counter-column col-lg-6 col-md-6 col-sm-12">
									<div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
										<div class="content">
											<div class="icon flaticon-robot-arm"></div>
											<div class="count-outer count-box">
												<span class="count-text" data-speed="2500" data-stop="<?php echo wp_kses($item['counter_stop'], true); ?>"><?php echo wp_kses($item['counter_start'], true); ?></span><?php echo wp_kses($item['alphabet_letter'], true); ?>
											</div>
											<h4 class="counter-title"><?php echo wp_kses($item['title'], true); ?></h4>
										</div>
									</div>
								</div>
								<?php endforeach;?>
							</div>
						</div>
						
					</div>
				</div>
				
				<!-- Accordian Column -->
				<div class="accordian-column">
					<div class="inner-column">
						<?php if($settings['title1']): ?>
						<!-- Sec Title -->
						<div class="sec-title">
							<h2><?php echo wp_kses($settings['title1'], true); ?></h2>
							<div class="separate"></div>
						</div>
						<?php endif; ?>
						<!--Accordian Box-->
						<ul class="accordion-box">
							<?php foreach( $settings['accordion'] as $key => $item ): ?>	
							<!--Block-->
							<li class="accordion block <?php if($key == 2) echo 'active-block'; ?>">
								<div class="acc-btn <?php if($key == 2) echo 'active'; ?>"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div><?php echo wp_kses($item['acc_title'], true); ?></div>
								<div class="acc-content <?php if($key == 2) echo 'current'; ?>">
									<div class="content">
										<div class="text"><?php echo wp_kses($item['acc_text'], true); ?></div>
									</div>
								</div>
							</li>
							<?php endforeach;?>
						</ul>
						
					</div>
				</div>
				
			</div>
		</div>
	</section>
	<!-- End Default Section -->
	
	<?php endif; 
    }
}
