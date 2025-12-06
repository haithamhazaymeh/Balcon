<?php get_header();
$data    = \SAWMALL\Includes\Classes\Common::instance()->data('single-sawmall_project')->get();
do_action( 'emarat_banner', $data );
$show_quick_contact = get_post_meta(get_the_id(), 'show_quick_contact', true);
?>

<?php while (have_posts()) : the_post();
    $project_img_one = get_post_meta(get_the_id(), 'project_image_one', true);
	$project_img_two = get_post_meta(get_the_id(), 'project_image_two', true);
	$projects_tabs = get_post_meta(get_the_id(), 'projects_tabs', true);
	
?>

<!--Page Title-->
<section class="page-title" style="background-image:url('<?php echo esc_url( $data->get( 'banner' ) ); ?>')">
    <div class="auto-container">
        <div class="clearfix">
            <div class="pull-left">
                <div class="title"><?php echo wp_kses( $data->get( 'text' ), true ); ?></div>
                <h2><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( wp_title( '' ) ); ?></h2>
            </div>
            <div class="pull-right">
                <ul class="page-breadcrumb">
                    <?php echo sawmall_the_breadcrumb(); ?>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--End Page Title-->

<!-- Project Detail Section -->
<section class="project-detail-section">
    <div class="auto-container">
        <!-- Upper Section -->
        <div class="upper-section">
            <div class="row clearfix">
            	<?php if($project_img_one['url']): ?>
                <!-- Image Column -->
                <div class="image-column col-lg-8 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="image">
                            <img src="<?php echo esc_url($project_img_one['url']); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" />
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php if($project_img_one['url']): ?>
                <!-- Image Column -->
                <div class="image-column col-lg-4 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <div class="image">
                            <img src="<?php echo esc_url($project_img_two['url']); ?>" alt="<?php esc_attr_e('Awesome Image', 'sawmall'); ?>" />
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Lower Section -->
        <div class="lower-section">
            <div class="row clearfix">
            
                <!-- Content Column -->
                <div class="content-column col-lg-8 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <h2><?php the_title(); ?></h2>
                        <div class="text">
                        	<?php the_content(); ?> 
                        <div>
                    </div>
                </div>
                    </div>
                </div>
                
                <!-- Content Column -->
                <div class="content-column col-lg-4 col-md-12 col-sm-12">
                    <div class="inner-column">
                        <h2><?php echo (get_post_meta( get_the_id(), 'portfolio_subtitle', true ));?></h2>
                        <div class="text"><?php echo (get_post_meta( get_the_id(), 'portfolio_desc', true ));?></div>
                        <?php if($projects_tabs):?>
                        <ul class="info-list">
                            <?php
                                for ( $i=0; $i < count( $projects_tabs['tab_title'] ); $i++ ) { 
                                    $tab_title = ( isset( $projects_tabs['tab_title'][$i] ) && !empty( $projects_tabs['tab_title'][$i] ) ) ? $projects_tabs['tab_title'][$i] : '';
                                    $tab_text = ( isset( $projects_tabs['tab_text'][$i] ) && !empty( $projects_tabs['tab_text'][$i] ) ) ? $projects_tabs['tab_text'][$i] : '';
                            ?>
                            <li><span><?php echo wp_kses_post($tab_title); ?></span><?php echo wp_kses_post($tab_text); ?></li>
                            <?php } ?>
                        </ul>
                        <?php endif ?>
                        
                        <?php if($show_quick_contact): ?>
                        <!-- Contact Box -->
                        <div class="contact-box">
                            <div class="inner-box" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/background/pattern-9.png)">
                                <div class="title"><?php echo (get_post_meta( get_the_id(), 'contact_subtitle', true ));?></div>
                                <h3><?php echo (get_post_meta( get_the_id(), 'contact_title', true ));?></h3>
                                <div class="text"><?php echo (get_post_meta( get_the_id(), 'contact_desc', true ));?></div>
                                <a href="<?php echo (get_post_meta( get_the_id(), 'contact_btn_link', true ));?>" class="theme-btn contact-btn"><?php echo (get_post_meta( get_the_id(), 'contact_btn_title', true ));?></a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
        </div>
          
    </div>
</section>
<!-- End Project Detail Section -->

<?php endwhile; ?>

<?php get_footer(); ?>
