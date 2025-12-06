<?php
///----Blog widgets---
//Recent Post
class Sawmall_Recent_Post extends WP_Widget
{
    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Recent_Post', /* Name */esc_html__('Sawmall Recent Post', 'sawmall'), array( 'description' => esc_html__('Show the Recent Post', 'sawmall')));
    }


    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);
        $title = apply_filters('widget_title', $instance['title']);

        echo wp_kses_post($before_widget); ?>

		<!-- Categories Widget -->
        <div class="popular-posts">
			<?php echo wp_kses_post($before_title.$title.$after_title); ?>
            <div class="widget-content">
                <?php $query_string = 'posts_per_page='.$instance['number'];
					if ($instance['cat']) {
						$query_string .= '&cat='.$instance['cat'];
					}
					$this->posts($query_string); 
				?>
            </div>
        </div>
        
        <?php echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['title'] = strip_tags($new_instance['title']);
        $instance['number'] = $new_instance['number'];
        $instance['cat'] = $new_instance['cat'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $title = ($instance) ? esc_attr($instance['title']) : esc_html__('Recent Post', 'sawmall');
        $number = ($instance) ? esc_attr($instance['number']) : 3;
        $cat = ($instance) ? esc_attr($instance['cat']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('No. of Posts:', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr($number); ?>" />
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('categories')); ?>"><?php esc_html_e('Category', 'sawmall'); ?></label>
            <?php wp_dropdown_categories(array('show_option_all'=>esc_html__('All Categories', 'sawmall'), 'selected'=>$cat, 'class'=>'widefat', 'name'=>$this->get_field_name('categories'))); ?>
        </p>

        <?php
    }

    public function posts($query_string)
    {
        $query = new WP_Query($query_string);
        if ($query->have_posts()):?>

            <!-- Title -->
            <?php
                global $post;
				while ($query->have_posts()): $query->the_post();
				$post_thumbnail_id = get_post_thumbnail_id($post->ID);
				$post_thumbnail_url = wp_get_attachment_url($post_thumbnail_id);
			?>
            <article class="post">
                <figure class="post-thumb" style="background-image:url(<?php echo esc_url($post_thumbnail_url); ?>); "><a href="<?php echo esc_url(get_permalink(get_the_id())); ?>" class="overlay-box"><span class="icon fa fa-link"></span></a></figure>
                <div class="text"><a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php echo wp_trim_words(get_the_title(), 7, '...'); ?></a></div>
                <div class="post-info"><?php echo get_the_date(); ?></div>
            </article>
            <?php endwhile; ?>

        <?php endif;
        wp_reset_postdata();
    }
}

//Our Gallery
class Sawmall_Our_Gallery extends WP_Widget
{
    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Our_Gallery', /* Name */esc_html__('Sawmall Our Gallery', 'sawmall'), array( 'description' => esc_html__('Show the Our Gallery', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);
        $title = apply_filters('widget_title', $instance['title']);

        echo wp_kses_post($before_widget); ?>

        <!-- Instagram Widget -->
        <div class="instagram-widget">
            <?php echo wp_kses_post($before_title.$title.$after_title); ?>
            <div class="widget-content">
                <div class="clearfix">
               		<?php
                        $args = array('post_type' => 'sawmall_project', 'showposts'=>$instance['number']);
						if ($instance['cat']) {
							$args['tax_query'] = array(array('taxonomy' => 'project_cat','field' => 'id','terms' => (array)$instance['cat']));
						}
						$this->posts($args); 
					?>
                </div>
            </div>
        </div>

        <?php echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['title'] = strip_tags($new_instance['title']);
        $instance['number'] = $new_instance['number'];
        $instance['cat'] = $new_instance['cat'];

        return $instance;
    }
    /** @see WP_Widget::form */
    public function form($instance)
    {
        $title = ($instance) ? esc_attr($instance['title']) : 'Our Gallery';
        $number = ($instance) ? esc_attr($instance['number']) : 6;
        $cat = ($instance) ? esc_attr($instance['cat']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Our Projects', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('Number of posts: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr($number); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('cat')); ?>"><?php esc_html_e('Category', 'sawmall'); ?></label>
            <?php wp_dropdown_categories(array('show_option_all'=>esc_html__('All Categories', 'sawmall'), 'selected'=>$cat, 'taxonomy' => 'project_cat', 'class'=>'widefat', 'name'=>$this->get_field_name('cat'))); ?>
        </p>

        <?php
    }

    public function posts($args)
    {
        $query = new WP_Query($args);
        if ($query->have_posts()):?>

            <!-- Title -->
            <?php
                global $post;
				while ($query->have_posts()): $query->the_post();
				$post_thumbnail_id = get_post_thumbnail_id($post->ID);
				$post_thumbnail_url = wp_get_attachment_url($post_thumbnail_id); 
			?>
            <figure class="post-thumb" style="background-image:url(<?php echo esc_url($post_thumbnail_url); ?>); "><a href="<?php echo esc_url(the_permalink(get_the_id())); ?>" class="overlay-box"><span class="icon fa fa-link"></span></a></figure>
            <?php endwhile; ?>

        <?php endif;
        wp_reset_postdata();
    }
}


///----footer widgets---
//About Company
class Sawmall_About_Us extends WP_Widget
{

    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_About_Us', /* Name */esc_html__('Sawmall About Us', 'sawmall'), array( 'description' => esc_html__('Show the About Us', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);

        echo wp_kses_post($before_widget); ?>

            <!--Footer Column-->
            <div class="logo-widget">
                <div class="logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url($instance['widget_logo_img']); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" /></a>
                </div>
                <div class="text"><?php echo wp_kses_post($instance['content']); ?></div>
            </div>
           
        <?php

        echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['widget_logo_img'] = $new_instance['widget_logo_img'];
        $instance['content'] = $new_instance['content'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $widget_logo_img = ($instance) ? esc_attr($instance['widget_logo_img']) : '';
        $content = ($instance) ? esc_attr($instance['content']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('widget_logo_img')); ?>"><?php esc_html_e('Logo url here:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Logo url', 'sawmall'); ?>" class="widefat experts_media_url" id="<?php echo esc_attr($this->get_field_id('widget_logo_img')); ?>" name="<?php echo esc_attr($this->get_field_name('widget_logo_img')); ?>" type="text" value="<?php echo esc_attr($widget_logo_img); ?>" />
            <a href="#" class="button experts_media_upload"><?php esc_html_e('Upload', 'sawmall'); ?></a>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('content')); ?>"><?php esc_html_e('Content:', 'sawmall'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('content')); ?>" name="<?php echo esc_attr($this->get_field_name('content')); ?>" ><?php echo wp_kses_post($content); ?></textarea>
        </p>
        
        <?php
    }
}

//Contact Info
class Sawmall_Contact_Info extends WP_Widget
{

    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Contact_Info', /* Name */esc_html__('Sawmall Contact Informataion', 'sawmall'), array( 'description' => esc_html__('Show the Contact Informataion', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);
		$title = apply_filters( 'widget_title', $instance['title'] );
        echo wp_kses_post($before_widget); ?>

            <!--Footer Column-->
            <div class="links-widget">
                <?php echo wp_kses_post($before_title.$title.$after_title); ?>
                <ul class="contact-link">
                    <?php if($instance['phone_no']): ?><li><span><?php esc_attr_e('Call:', 'sawmall');?></span> <?php echo wp_kses_post($instance['phone_no']); ?></li><?php endif; ?>
                    <?php if($instance['email_address']): ?><li><span><?php esc_attr_e('Write:', 'sawmall');?></span> <?php echo wp_kses_post($instance['email_address']); ?></li><?php endif; ?>
                    <?php if($instance['address']): ?><li><span><?php esc_attr_e('Find Us:', 'sawmall');?></span> <?php echo wp_kses_post($instance['address']); ?></li><?php endif; ?>
                </ul>
            </div>
           
        <?php

        echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['title'] = $new_instance['title'];
        $instance['phone_no'] = $new_instance['phone_no'];
		$instance['email_address'] = $new_instance['email_address'];
		$instance['address'] = $new_instance['address'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $title = ($instance) ? esc_attr($instance['title']) : 'Contact Us';
        $phone_no = ($instance) ? esc_attr($instance['phone_no']) : '';
		$email_address = ($instance) ? esc_attr($instance['email_address']) : '';
		$address = ($instance) ? esc_attr($instance['address']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('phone_no')); ?>"><?php esc_html_e('Phone Number: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('phone_no')); ?>" name="<?php echo esc_attr($this->get_field_name('phone_no')); ?>" type="text" value="<?php echo esc_attr($phone_no); ?>" />
        </p>
		<p>
            <label for="<?php echo esc_attr($this->get_field_id('email_address')); ?>"><?php esc_html_e('Email Address: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('email_address')); ?>" name="<?php echo esc_attr($this->get_field_name('email_address')); ?>" type="text" value="<?php echo esc_attr($email_address); ?>" />
        </p>
		<p>
            <label for="<?php echo esc_attr($this->get_field_id('address')); ?>"><?php esc_html_e('Address: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('address')); ?>" name="<?php echo esc_attr($this->get_field_name('address')); ?>" type="text" value="<?php echo esc_attr($address); ?>" />
        </p>
        
        <?php
    }
}

///----footer widgets Two---
//About Company
class Sawmall_About_Us_V2 extends WP_Widget
{

    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_About_Us_V2', /* Name */esc_html__('Sawmall About Us V2', 'sawmall'), array( 'description' => esc_html__('Show the About Us V2', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);

        echo wp_kses_post($before_widget); ?>

            <!--Footer Column-->
            <div class="logo-widget">
                <div class="logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url($instance['widget_logo_img']); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" /></a>
                </div>
                <div class="text"><?php echo wp_kses_post($instance['content']); ?></div>
                <ul class="contact-link">
                    <?php if($instance['phone_no']): ?><li><span><?php esc_attr_e('Call:', 'sawmall');?></span> <?php echo wp_kses_post($instance['phone_no']); ?></li><?php endif; ?>
                    <?php if($instance['email_address']): ?><li><span><?php esc_attr_e('Write:', 'sawmall');?></span> <?php echo wp_kses_post($instance['email_address']); ?></li><?php endif; ?>
                    <?php if($instance['address']): ?><li><span><?php esc_attr_e('Find Us:', 'sawmall');?></span> <?php echo wp_kses_post($instance['address']); ?></li><?php endif; ?>
                </ul>
            </div>
           
        <?php

        echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['widget_logo_img'] = $new_instance['widget_logo_img'];
        $instance['content'] = $new_instance['content'];
        $instance['phone_no'] = $new_instance['phone_no'];
		$instance['email_address'] = $new_instance['email_address'];
		$instance['address'] = $new_instance['address'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $widget_logo_img = ($instance) ? esc_attr($instance['widget_logo_img']) : 'https://expert-themes.com/newwp/sawmall/wp-content/uploads/2020/12/footer-logo-1.png';
        $content = ($instance) ? esc_attr($instance['content']) : '';
        $phone_no = ($instance) ? esc_attr($instance['phone_no']) : '';
		$email_address = ($instance) ? esc_attr($instance['email_address']) : '';
		$address = ($instance) ? esc_attr($instance['address']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('widget_logo_img')); ?>"><?php esc_html_e('Logo url here:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Logo url', 'sawmall'); ?>" class="widefat experts_media_url" id="<?php echo esc_attr($this->get_field_id('widget_logo_img')); ?>" name="<?php echo esc_attr($this->get_field_name('widget_logo_img')); ?>" type="text" value="<?php echo esc_attr($widget_logo_img); ?>" />
            <a href="#" class="button experts_media_upload"><?php esc_html_e('Upload', 'sawmall'); ?></a>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('content')); ?>"><?php esc_html_e('Content:', 'sawmall'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('content')); ?>" name="<?php echo esc_attr($this->get_field_name('content')); ?>" ><?php echo wp_kses_post($content); ?></textarea>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('phone_no')); ?>"><?php esc_html_e('Phone Number: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('phone_no')); ?>" name="<?php echo esc_attr($this->get_field_name('phone_no')); ?>" type="text" value="<?php echo esc_attr($phone_no); ?>" />
        </p>
		<p>
            <label for="<?php echo esc_attr($this->get_field_id('email_address')); ?>"><?php esc_html_e('Email Address: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('email_address')); ?>" name="<?php echo esc_attr($this->get_field_name('email_address')); ?>" type="text" value="<?php echo esc_attr($email_address); ?>" />
        </p>
		<p>
            <label for="<?php echo esc_attr($this->get_field_id('address')); ?>"><?php esc_html_e('Address: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('address')); ?>" name="<?php echo esc_attr($this->get_field_name('address')); ?>" type="text" value="<?php echo esc_attr($address); ?>" />
        </p>
        
        <?php
    }
}

//Latest News
class Sawmall_Latest_News extends WP_Widget
{
    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Latest_News', /* Name */esc_html__('Sawmall Latest News', 'sawmall'), array( 'description' => esc_html__('Show the Latest News', 'sawmall')));
    }


    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);
        $title = apply_filters('widget_title', $instance['title']);

        echo wp_kses_post($before_widget); ?>

		<!-- Categories Widget -->
        <div class="news-widget">
			<?php echo wp_kses_post($before_title.$title.$after_title); ?>
            <!-- Footer Column -->
            <div class="widget-content">
                <?php $query_string = 'posts_per_page='.$instance['number'];
					if ($instance['cat']) {
						$query_string .= '&cat='.$instance['cat'];
					}
					$this->posts($query_string); 
				?>
            </div>
        </div>
        
        <?php echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['title'] = strip_tags($new_instance['title']);
        $instance['number'] = $new_instance['number'];
        $instance['cat'] = $new_instance['cat'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $title = ($instance) ? esc_attr($instance['title']) : esc_html__('Latest News', 'sawmall');
        $number = ($instance) ? esc_attr($instance['number']) : 2;
        $cat = ($instance) ? esc_attr($instance['cat']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('No. of Posts:', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr($number); ?>" />
        </p>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('categories')); ?>"><?php esc_html_e('Category', 'sawmall'); ?></label>
            <?php wp_dropdown_categories(array('show_option_all'=>esc_html__('All Categories', 'sawmall'), 'selected'=>$cat, 'class'=>'widefat', 'name'=>$this->get_field_name('categories'))); ?>
        </p>

        <?php
    }

    public function posts($query_string)
    {
        $query = new WP_Query($query_string);
        if ($query->have_posts()):?>

            <!-- Title -->
            <?php
                global $post;
				while ($query->have_posts()): $query->the_post();
				$post_thumbnail_id = get_post_thumbnail_id($post->ID);
				$post_thumbnail_url = wp_get_attachment_url($post_thumbnail_id);
			?>
            <div class="post">
                <div class="thumb" style="background-image:url(<?php echo esc_url($post_thumbnail_url); ?>); "><a href="<?php echo esc_url(get_permalink(get_the_id())); ?>"></a></div>
                <h4><a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php echo wp_trim_words(get_the_title(), 7, '...'); ?></a></h4>
                <span class="date"><?php echo get_the_date(); ?></span>
            </div>
            <?php endwhile; ?>

        <?php endif;
        wp_reset_postdata();
    }
}

//Subcribe Form
class Sawmall_Subscribe extends WP_Widget
{
    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Subscribe', /* Name */esc_html__('Sawmall Subscribe Form', 'sawmall'), array( 'description' => esc_html__('Show the information about company', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);
        $title = apply_filters('widget_title', $instance['title']);

        echo wp_kses_post($before_widget); ?>

        <!--Footer Column-->
        <div class="newsletter-widget">
            <?php echo wp_kses_post($before_title.$title.$after_title); ?>
            <div class="text"><?php echo wp_kses_post($instance['text']); ?></div>
            <div class="newsletter-form">
                <?php echo do_shortcode($instance['form_url']); ?>
            </div>
            
			<?php if ($instance['show']): ?>
            <ul class="social-icon-one">
                <li class="title"><?php esc_html_e('Follow Us:', 'sawmall'); ?></li>
                <?php echo wp_kses_post(sawmall_get_social_icons2()); ?>
            </ul>
            <?php endif; ?>
            
        </div>

        <?php echo wp_kses_post($after_widget);
    }

    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['title'] = $new_instance['title'];
        $instance['text'] = $new_instance['text'];
        $instance['form_url'] = $new_instance['form_url'];
		$instance['show'] = $new_instance['show'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $title = ($instance) ? esc_attr($instance['title']) : esc_html__('Subscribe Now', 'sawmall');
        $text = ($instance) ? esc_attr($instance['text']) : '';
        $form_url = ($instance) ? esc_attr($instance['form_url']) : '';
		$show = ($instance) ? esc_attr($instance['show']) : ''; ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Subscribe Now', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('text')); ?>"><?php esc_html_e('Content:', 'sawmall'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('text')); ?>" name="<?php echo esc_attr($this->get_field_name('text')); ?>" ><?php echo wp_kses_post($text); ?></textarea>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('form_url')); ?>"><?php esc_html_e('Subcribe ID:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('MailChimp Form Id', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('form_url')); ?>" name="<?php echo esc_attr($this->get_field_name('form_url')); ?>" type="text" value="<?php echo esc_attr($form_url); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('show')); ?>"><?php esc_html_e('Show Social Icons:', 'sawmall'); ?></label>
            <?php $selected = ($show) ? ' checked="checked"' : ''; ?>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('show')); ?>"<?php echo esc_attr($selected); ?> name="<?php echo esc_attr($this->get_field_name('show')); ?>" type="checkbox" value="true" />
        </p>

        <?php
    }
}


///----Service Sidebar widgets---
//Services SideBar
class Sawmall_services_sidebar extends WP_Widget
{
    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_services_sidebar', /* Name */esc_html__('Sawmall Services Sidebar', 'sawmall'), array( 'description' => esc_html__('Show the Services Sidebar', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);

        echo wp_kses_post($before_widget); ?>

        <!--Blog Category Widget-->
        <div class="sidebar-blog-category">
            <ul class="blog-cat">
            <?php
                $args = array('post_type' => 'sawmall_service', 'showposts'=>$instance['number']);
				if ($instance['cat']) {
					$args['tax_query'] = array(array('taxonomy' => 'service_cat','field' => 'id','terms' => (array)$instance['cat']));
				}
				$this->posts($args); 
			?>
            </ul>
        </div>

        <?php echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['number'] = $new_instance['number'];
        $instance['cat'] = $new_instance['cat'];

        return $instance;
    }
    /** @see WP_Widget::form */
    public function form($instance)
    {
        $number = ($instance) ? esc_attr($instance['number']) : 6;
        $cat = ($instance) ? esc_attr($instance['cat']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php esc_html_e('Number of posts: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="text" value="<?php echo esc_attr($number); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('cat')); ?>"><?php esc_html_e('Category', 'sawmall'); ?></label>
            <?php wp_dropdown_categories(array('show_option_all'=>esc_html__('All Categories', 'sawmall'), 'selected'=>$cat, 'taxonomy' => 'service_cat', 'class'=>'widefat', 'name'=>$this->get_field_name('cat'))); ?>
        </p>

        <?php
    }

    public function posts($args)
    {
        $query = new WP_Query($args);
        if ($query->have_posts()):?>

            <!-- Title -->
            <?php
                $curr_post = get_the_id();
        while ($query->have_posts()): $query->the_post();
        global $post;
        $post_name = $post->ID; ?>
            <li class="<?php if ($post_name == $curr_post) {
            echo 'current';
        } ?>"><a href="<?php echo esc_url(get_the_permalink(get_the_id())); ?>"><?php the_title(); ?></a></li>
            <?php endwhile; ?>

        <?php endif;
        wp_reset_postdata();
    }
}

//Our Brochures
class Sawmall_Brochures extends WP_Widget
{

    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Brochures', /* Name */esc_html__('Sawmall Our Brochures', 'sawmall'), array( 'description' => esc_html__('Show the info Our Brochures', 'sawmall')));
    }
    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);

        echo wp_kses_post($before_widget); ?>

			<!--Brochure-->
            <div class="brochure-widget">
                <?php if($instance['brochures_title']): ?>
                <div class="brochure-box">
                    <div class="inner">
                        <span class="icon fa fa-file-pdf-o"></span>
                        <div class="text"><?php echo wp_kses_post($instance['brochures_title']); ?></div>
                    </div>
                    <a href="<?php echo esc_url($instance['brochures_link']); ?>" class="overlay-link"></a>
                </div>
                <?php endif; ?>
                
                <?php if($instance['presentation_title']): ?>
                <div class="brochure-box">
                    <div class="inner">
                        <span class="icon fa fa-file-powerpoint-o"></span>
                        <div class="text"><?php echo wp_kses_post($instance['presentation_title']); ?></div>
                    </div>
                    <a href="<?php echo esc_url($instance['presentation_link']); ?>" class="overlay-link"></a>
                </div>
                <?php endif; ?>
            </div>

        <?php

        echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['brochures_title'] = $new_instance['brochures_title'];
        $instance['brochures_link'] = $new_instance['brochures_link'];
        $instance['presentation_title'] = $new_instance['presentation_title'];
        $instance['presentation_link'] = $new_instance['presentation_link'];

        return $instance;
    }
    /** @see WP_Widget::form */
    public function form($instance)
    {
        $brochures_title = ($instance) ? esc_attr($instance['brochures_title']) : 'Download Brochures';
        $brochures_link = ($instance) ? esc_attr($instance['brochures_link']) : '#';
        $presentation_title = ($instance) ? esc_attr($instance['presentation_title']) : 'Company Presentation';
        $presentation_link = ($instance) ? esc_attr($instance['presentation_link']) : '#'; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('brochures_title')); ?>"><?php esc_html_e('Brochures Title:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Download Brochures', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('brochures_title')); ?>" name="<?php echo esc_attr($this->get_field_name('brochures_title')); ?>" type="text" value="<?php echo esc_attr($brochures_title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('brochures_link')); ?>"><?php esc_html_e('Brochures Link:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('#', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('brochures_link')); ?>" name="<?php echo esc_attr($this->get_field_name('brochures_link')); ?>" type="text" value="<?php echo esc_attr($brochures_link); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('presentation_title')); ?>"><?php esc_html_e('Presentation Title:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Company Presentation', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('presentation_title')); ?>" name="<?php echo esc_attr($this->get_field_name('presentation_title')); ?>" type="text" value="<?php echo esc_attr($presentation_title); ?>" />
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('presentation_link')); ?>"><?php esc_html_e('Presentation Link:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('#', 'sawmall'); ?>" class="widefat" id="<?php echo esc_attr($this->get_field_id('presentation_link')); ?>" name="<?php echo esc_attr($this->get_field_name('presentation_link')); ?>" type="text" value="<?php echo esc_attr($presentation_link); ?>" />
        </p>

        <?php
    }
}

//Our Business
class Sawmall_Our_Business extends WP_Widget
{

    /** constructor */
    public function __construct()
    {
        parent::__construct( /* Base ID */'Sawmall_Our_Business', /* Name */esc_html__('Sawmall Our Business', 'sawmall'), array( 'description' => esc_html__('Show the Our Business', 'sawmall')));
    }

    /** @see WP_Widget::widget */
    public function widget($args, $instance)
    {
        extract($args);

        echo wp_kses_post($before_widget); ?>

            <!-- Business Box -->
            <div class="business-box">
                <div class="widget-content" style="background-image:url(<?php echo esc_url($instance['bg_img']); ?>)">
                    <h3><?php echo wp_kses_post($instance['title']); ?></h3>
                    <div class="text"><?php echo wp_kses_post($instance['content']); ?></div>
                    <a class="more" href="<?php echo esc_url($instance['btn_link']); ?>"><?php echo wp_kses_post($instance['btn_title']); ?> <span class="fa fa-angle-double-right"></span></a>
                </div>
            </div>
           
        <?php

        echo wp_kses_post($after_widget);
    }


    /** @see WP_Widget::update */
    public function update($new_instance, $old_instance)
    {
        $instance = $old_instance;

        $instance['bg_img'] = $new_instance['bg_img'];
        $instance['title'] = $new_instance['title'];
        $instance['content'] = $new_instance['content'];
		$instance['btn_title'] = $new_instance['btn_title'];
		$instance['btn_link'] = $new_instance['btn_link'];

        return $instance;
    }

    /** @see WP_Widget::form */
    public function form($instance)
    {
        $bg_img = ($instance) ? esc_attr($instance['bg_img']) : '';
        $title = ($instance) ? esc_attr($instance['title']) : '';
        $content = ($instance) ? esc_attr($instance['content']) : '';
		$btn_title = ($instance) ? esc_attr($instance['btn_title']) : '';
		$btn_link = ($instance) ? esc_attr($instance['btn_link']) : ''; ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('bg_img')); ?>"><?php esc_html_e('BG Image url here:', 'sawmall'); ?></label>
            <input placeholder="<?php esc_attr_e('Image url', 'sawmall'); ?>" class="widefat experts_media_url" id="<?php echo esc_attr($this->get_field_id('bg_img')); ?>" name="<?php echo esc_attr($this->get_field_name('bg_img')); ?>" type="text" value="<?php echo esc_attr($bg_img); ?>" />
            <a href="#" class="button experts_media_upload"><?php esc_html_e('Upload', 'sawmall'); ?></a>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'sawmall'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" ><?php echo wp_kses_post($title); ?></textarea>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('content')); ?>"><?php esc_html_e('Content:', 'sawmall'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('content')); ?>" name="<?php echo esc_attr($this->get_field_name('content')); ?>" ><?php echo wp_kses_post($content); ?></textarea>
        </p>
		<p>
            <label for="<?php echo esc_attr($this->get_field_id('btn_title')); ?>"><?php esc_html_e('Button Title: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('btn_title')); ?>" name="<?php echo esc_attr($this->get_field_name('btn_title')); ?>" type="text" value="<?php echo esc_attr($btn_title); ?>" />
        </p>
		<p>
            <label for="<?php echo esc_attr($this->get_field_id('btn_link')); ?>"><?php esc_html_e('Button Link: ', 'sawmall'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('btn_link')); ?>" name="<?php echo esc_attr($this->get_field_name('btn_link')); ?>" type="text" value="<?php echo esc_attr($btn_link); ?>" />
        </p>
        
        <?php
    }
}
