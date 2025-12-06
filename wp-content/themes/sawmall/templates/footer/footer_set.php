<?php
/**
 * Footer Template  File
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */

$options = sawmall_WSH()->option();

$bg_img    = $options->get( 'footer_bg_img' );
$bg_img    = sawmall_set( $bg_img, 'url', SAWMALL_URI . 'assets/images/background/map-pattern.png' );

$allowed_html = wp_kses_allowed_html('post');
?>

	<!-- Main Footer -->
    <footer class="main-footer" <?php if($bg_img):?>style="background-image: url(<?php echo esc_url($bg_img);?>)"<?php endif; ?>>
		<?php
			$icons = $options->get( 'footer_social_media_tabs_v3' );
			if ( $icons ) :
		?>
        <div class="footer-social-box">
			<div class="auto-container">
				<ul class="social-nav">
					<?php 
                        for ( $i=0; $i < count( $icons['select_social_media'] ); $i++ ) {
                        $social_icon = ( isset( $icons['select_social_media'][$i] ) && !empty( $icons['select_social_media'][$i] ) ) ? $icons['select_social_media'][$i] : '';
                        $social_link = ( isset( $icons['link_social_media'][$i] ) && !empty( $icons['link_social_media'][$i] ) ) ? $icons['link_social_media'][$i] : '';
                    ?>
                    <li><a target="_blank" href="<?php echo esc_url($social_link); ?>"><span class="fa <?php echo esc_attr($social_icon); ?>"></span></a></li>
                <?php } ?>
                </ul>
			</div>
		</div>
        <?php endif;?>
        
    	<?php if (is_active_sidebar('footer-sidebar')) { ?>
        <div class="auto-container">
        	<!--Widgets Section-->
            <div class="widgets-section">
            	<div class="row clearfix">
					<?php dynamic_sidebar('footer-sidebar'); ?>
				</div>
			</div>
		</div>
		<?php } ?>
		
        <div class="footer-bottom">
			<div class="auto-container">
				<div class="clearfix">
					<div class="pull-left">
						<div class="copyright"><?php echo wp_kses($options->get('copyright_text', '© Copyright 2023. All Rights Reserved. Designed by Expert Themes'), $allowed_html); ?></div>
					</div>
					<div class="pull-right">
						<ul class="footer-nav">
							<?php wp_nav_menu(array( 'theme_location' => 'footer_menu', 'container_id' => 'navbar-collapse-1',
								'container_class'=>'navbar-collapse collapse navbar-right',
								'menu_class'=>'nav navbar-nav',
								'fallback_cb'=>false,
								'items_wrap' => '%3$s',
								'container'=>false,
								'depth'=>'3',
								'walker'=> new Bootstrap_walker()
							)); ?>
						</ul>
					</div>
				</div>
			</div>
		</div>
		
	</footer>
	