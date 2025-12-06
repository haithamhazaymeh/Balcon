<?php
/**
 * Footer Template  File
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */

$options = sawmall_WSH()->option();

$bg_img2    = $options->get( 'footer_bg_img2' );
$bg_img2    = sawmall_set( $bg_img2, 'url', SAWMALL_URI . 'assets/images/background/6.jpg' );

$allowed_html = wp_kses_allowed_html('post');
?>

	<!-- Footer Style Two -->
    <footer class="footer-style-two" <?php if($bg_img2):?>style="background-image: url(<?php echo esc_url($bg_img2);?>)"<?php endif; ?>>
    	<?php if (is_active_sidebar('footer-sidebar-2')) { ?>
        <div class="auto-container">
        	<!--Widgets Section-->
            <div class="widgets-section">
            	<div class="row clearfix">
					<?php dynamic_sidebar('footer-sidebar-2'); ?>
				</div>
			</div>
		</div>
		<?php } ?>
		<div class="footer-bottom">
			<div class="auto-container">
				<div class="clearfix">
					<div class="pull-left">
						<div class="copyright"><?php echo wp_kses($options->get('copyright_text2', '© Copyright 2022. All Rights Reserved. Designed by Expert Themes'), $allowed_html); ?></div>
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

