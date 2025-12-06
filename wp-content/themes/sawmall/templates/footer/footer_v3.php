<?php
/**
 * Footer Template  File
 *
 * @package SAWMALL
 * @author  Expert Themes
 * @version 1.0
 */

$options = sawmall_WSH()->option();

$bg_img3    = $options->get( 'footer_bg_img3' );
$bg_img3    = sawmall_set( $bg_img3, 'url', SAWMALL_URI . 'assets/images/background/6.jpg' );

$allowed_html = wp_kses_allowed_html('post');
?>

	<!-- Footer Style Two -->
    <footer class="footer-style-two" <?php if($bg_img3):?>style="background-image: url(<?php echo esc_url($bg_img3);?>)"<?php endif; ?>>
    	<?php if (is_active_sidebar('footer-sidebar-3')) { ?>
        <div class="auto-container">
        	<!--Widgets Section-->
            <div class="widgets-section">
            	<div class="row clearfix">
					<?php dynamic_sidebar('footer-sidebar-3'); ?>
				</div>
			</div>
		</div>
		<?php } ?>
		<div class="footer-bottom">
			<div class="auto-container">
				<div class="clearfix">
					<div class="pull-left">
						<div class="copyright"><?php echo wp_kses($options->get('copyright_text3', '© Copyright 2020. All Rights Reserved. Designed by Expert Themes'), $allowed_html); ?></div>
					</div>
					<?php if($options->get( 'footer_menu_v3' )){?>
					<div class="pull-right">
						<ul class="footer-nav">
							<?php echo wp_kses( $options->get( 'footer_menu_v3'), true ); ?>
						</ul>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
		
	</footer>

