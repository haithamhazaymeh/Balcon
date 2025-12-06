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
class Our_Faqs_V2 extends Widget_Base {

	/**
	 * Get widget name.
	 * Retrieve button widget name.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'sawmall_our_faqs_v2';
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
		return esc_html__( 'Sawmall Our Faqs V2', 'sawmall' );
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
	
	public function get_script_depends() {
		wp_register_script( 'faq-script-v2', YT_URL . 'assets/js/faqs-v2.js', [ 'elementor-frontend' ], '1.0.0', true );
		return [ 'faq-script-v2' ];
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
			'our_faqs_v2',
			[
				'label' => esc_html__( 'sawmall Our Faqs V2', 'sawmall' ),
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
						'image' => get_template_directory_uri() . '/assets/images/redux/layout/faqs/faq-03.png'
					],
				],
			]
		);
		$this->add_control(
			'query_number',
			[
				'label'   => esc_html__( 'Number of post', 'sawmall' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 1,
				'max'     => 100,
				'step'    => 1,
			]
		);
		$this->add_control(
			'text_limit',
			[
				'label'   => esc_html__( 'Text Limit', 'sawmall' ),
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
				'label'   => esc_html__( 'Order By', 'sawmall' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => esc_html__( 'Date', 'sawmall' ),
					'title'      => esc_html__( 'Title', 'sawmall' ),
					'menu_order' => esc_html__( 'Menu Order', 'sawmall' ),
					'rand'       => esc_html__( 'Random', 'sawmall' ),
				),
			]
		);
		$this->add_control(
			'query_order',
			[
				'label'   => esc_html__( 'Order', 'sawmall' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'DESC' => esc_html__( 'DESC', 'sawmall' ),
					'ASC'  => esc_html__( 'ASC', 'sawmall' ),
				),
			]
		);
		$this->add_control(
            'query_category', 
			[
				'type' => Controls_Manager::SELECT,
				'label' => esc_html__('Category', 'sawmall'),
				'options' => get_faqs_categories(),
				'label_block' => true,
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
					'{{WRAPPER}} .faq-page-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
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
					'{{WRAPPER}} .faq-page-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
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
					'{{WRAPPER}} .faq-page-section
					',				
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
		$this->add_control(
            'accordion_bg_color',
            [
                'label' => __('Accordion BG Color', 'sawmall'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block' => 'background-color: {{VALUE}}'
                ],
                'separator' => 'before',
			]
        );
		$this->add_control(
            'accordion_border_radius',
            [
                'label' => __('Accordion Border Radius', 'sawmall'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
            ]
        );
		$this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'accordion_border_type',
                'selector' => '{{WRAPPER}} .accordion-box .block',				
				'separator' => 'before',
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
            'loop_icon_border_radius',
            [
                'label' => __('Icon Border Radius', 'sawmall'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .accordion-box .block .icon-outer .icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
				'condition'             => [
					'show_loop_plus_icon_style'    => 'yes',
				]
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
		
        $paged = sawmall_set($_POST, 'paged') ? esc_attr($_POST['paged']) : 1;

		$this->add_render_attribute( 'wrapper', 'class', 'templatepath-sawmall' );
		$args = array(
			'post_type'      => 'sawmall_faqs',
			'posts_per_page' => sawmall_set( $settings, 'query_number' ),
			'orderby'        => sawmall_set( $settings, 'query_orderby' ),
			'order'          => sawmall_set( $settings, 'query_order' ),
			'paged'         => $paged
		);
		
		if( sawmall_set( $settings, 'query_category' ) ) $args['faqs_cat'] = sawmall_set( $settings, 'query_category' );
		$query = new \WP_Query( $args );

		if ( $query->have_posts()) { 
		
		$count = 1;
		$left_arr = array();
   		$right_arr = array();
					
		?>
		<?php while ( $query->have_posts() ) : $query->the_post();
				
				if($count > 2) $count = 1;
				$active_block = ( $query->current_post == 0 ) ? 'active-block' : '';
				$active = ( $query->current_post == 0 ) ? 'active' : '';
				$current = ( $query->current_post == 0 ) ? 'current' : '';
			?>
			<?php if( ($count == 1)):
				$left_arr[get_the_id()] = ' <li class="accordion block '.$active_block.'">
												<div class="acc-btn '.$active.'"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div>'.get_the_title(get_the_id()).'</div>
												<div class="acc-content '.$current.'">
													<div class="content">
														<div class="text">'.sawmall_trim(get_the_content(), $settings['text_limit']).'</div>
													</div>
												</div>
											</li>';
			?>
			<?php else:
				$right_arr[get_the_id()] = ' <li class="accordion block">
												<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div>'.get_the_title(get_the_id()).'</div>
												<div class="acc-content">
													<div class="content">
														<div class="text">'.sawmall_trim(get_the_content(), $settings['text_limit']).'</div>
													</div>
												</div>
											</li>';
		?>
		<?php endif; ?>
		<?php $count++; endwhile; ?>	
		
		<!-- Faq Page Section -->
		<section class="faq-page-section">
			<div class="auto-container">
				<div class="row clearfix">
					
					<!-- Column -->
					<div class="column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							
							<!--Accordian Box-->
							<ul class="accordion-box">
								<?php foreach($left_arr as $key => $content):?>
									<?php echo wp_kses_post($content);?>
								<?php endforeach;?>
							</ul>
							
						</div>
					</div>
					
					<!-- Column -->
					<div class="column col-lg-6 col-md-12 col-sm-12">
						<div class="inner-column">
							
							<!--Accordian Box-->
							<ul class="accordion-box">
								<?php foreach($right_arr as $key => $right_content):?>
									<?php echo wp_kses_post($right_content);?>
								<?php endforeach;?>
							</ul>
							
						</div>
					</div>
					
				</div>
			</div>
		</section>
		<!-- End Faq Page Section -->
            
        <?php }
		wp_reset_postdata();
	}

}
