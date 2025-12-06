<?php
/**
 * Banner Template
 *
 * @package    WordPress
 * @subpackage Theme Kalia
 * @author     Theme Kalia
 * @version    1.0
 */

if ($data->get('enable_banner') and $data->get('banner_type') == 'e' and ! empty($data->get('banner_elementor'))) {
    echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display($data->get('banner_elementor'));

    return false;
}

?>
<?php if ($data->get('enable_banner')) : ?>

    <!--Page Title-->
    <section class="page-title" style="background-image:url('<?php echo esc_url( $data->get( 'banner' ) ); ?>')">
    	<div class="auto-container">
			<div class="clearfix">
				<div class="pull-left">
					<h2><?php if( $data->get( 'title' ) ) echo wp_kses( $data->get( 'title' ), true ); else( wp_title( '' ) ); ?></h2>
				</div>
				<?php if(sawmall_the_breadcrumb()){ ?>
                <div class="pull-right">
					<ul class="page-breadcrumb">
						<?php echo wp_kses(sawmall_the_breadcrumb(), true); ?>
					</ul>
				</div>
                <?php } ?>
			</div>
        </div>
    </section>
    <!--End Page Title-->
        
<?php endif; ?>
