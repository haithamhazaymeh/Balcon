<?php namespace SAWMALLPLUGIN\Element;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Group_Control_Typography;
use Elementor\Scheme_Typography;
use Elementor\Scheme_Color;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Widget_Base;
use Elementor\Utils;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Plugin;

/**
 * Elementor button widget.
 * Elementor widget that displays a button with the ability to control every
 * aspect of the button design.
 *
 * @since 1.0.0
 */
class Contact_Us extends Widget_Base {

    /**
     * Get widget name.
     * Retrieve button widget name.
     *
     * @since  1.0.0
     * @access public
     * @return string Widget name.
     */
    public function get_name() {
        return 'sawmall_Contact_us';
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
        return esc_html__( 'Sawmall Contact Us', 'sawmall' );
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
            'contact_us',
            [
                'label' => esc_html__( 'Sawmall Contact Us', 'sawmall' ),
            ]
        );
        $this->add_control(
            'title',
            [
                'label'       => __('Title', 'sawmall'),
				'label_block' => true,
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your title', 'sawmall')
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
                'placeholder' => __('Enter Contact Form 7 Url', 'sawmall')
            ]
        );
		
        $this->add_control(
            'title2',
            [
                'label'       => __('Title', 'sawmall'),
				'label_block' => true,
                'type'        => Controls_Manager::TEXT,
                'dynamic'     => [
                    'active' => true,
                ],
                'placeholder' => __('Enter your Title', 'sawmall'),
                'default'     => __('Contact info', 'sawmall')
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
                'placeholder' => __('Enter your Text', 'sawmall')
            ]
        );
		$this->add_control(
              'info', 
			  	[
            		'type' => Controls_Manager::REPEATER,
            		'separator' => 'before',
            		'default' =>
						[
                			['title1' => esc_html__('STRUCTURE AVENUE', 'sawmall')],
                			['title1' => esc_html__('+ (123) 456 7890', 'sawmall')],
                			['title1' => esc_html__('WORKING HOURS', 'sawmall')],
						],
            		'fields' => 
						[
							[
                    			'name' => 'icons',
                    			'label' => esc_html__('Enter The icons', 'sawmall'),
                    			'type' => Controls_Manager::SELECT2,
                    			'options'  => get_fontawesome_icons()
                			],
							[
                    			'name' => 'title1',
                    			'label' => esc_html__('Title', 'sawmall'),
                    			'type' => Controls_Manager::TEXTAREA,
								'default' => esc_html__('', 'sawmall')
                			],
							[
                    			'name' => 'description',
                    			'label' => esc_html__('Description', 'sawmall'),
                    			'type' => Controls_Manager::TEXTAREA,
								'default' => esc_html__('', 'sawmall')
                			],
            			],
            	    'title_field' => '{{title1}}',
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
        ?>
		
        <!-- Contact Page Section -->
        <section class="contact-page-section">
            <div class="auto-container">
                <div class="row clearfix">
                    
                    <!-- Column -->
                    <div class="form-column col-lg-8 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <!-- Sec Title -->
                            <?php if($settings['title']): ?>
                            <div class="sec-title">
                                <h2><?php echo wp_kses($settings['title'], true); ?></h2>
                                <div class="separate"></div>
                            </div>
                            <?php endif; ?>
                            <!-- Contact Form -->
                            <div class="contact-form">
                                 <?php echo do_shortcode($settings['contact_form_url']); ?>   
                            </div>
                            <!-- End Contact Form -->
                            
                        </div>
                    </div>
                    
                    <!-- Column -->
                    <div class="info-column col-lg-4 col-md-12 col-sm-12">
                        <div class="inner-column">
                            <!-- Sec Title -->
                            <?php if($settings['title2']): ?>
                            <div class="sec-title">
                                <h2><?php echo wp_kses($settings['title2'], true); ?></h2>
                                <div class="separate"></div>
                            </div>
                            <?php endif; ?>
                            <div class="text"><?php echo wp_kses($settings['text'], true); ?></div>
                            
                            <ul class="contact-info">
                                <?php foreach( $settings['info'] as $key => $item ): ?>
                                <li>
                                    <span class="icon <?php echo esc_attr($item['icons']); ?>"></span> 
                                    <strong><?php echo wp_kses($item['title1'], true); ?></strong>
                                    <?php echo wp_kses($item['description'], true); ?>
                                </li>
    							<?php endforeach; ?>
                            </ul>
                            
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- End Contact Page Section -->
        
        <?php
    }
}
