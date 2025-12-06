<?php
/**
 * 404 page file
 *
 * @package    WordPress
 * @subpackage Sawmall
 * @author     Expert Themes 
 * @version    1.0
 */

$text = sprintf(__('It seems we can\'t find what you\'re looking for. Perhaps searching can help or go back to <a href="%s">Homepage</a>', 'sawmall'), esc_html(home_url('/')));
$allowed_html = wp_kses_allowed_html('post');
?>
<?php get_header();
$data = \SAWMALL\Includes\Classes\Common::instance()->data('404')->get();
$options = sawmall_WSH()->option();

$error_page_img    = $options->get('error_page_image');
$error_page_img    = sawmall_set($error_page_img, 'url');
$error_page_img = ($error_page_img) ? $error_page_img : get_template_directory_uri() . '/assets/images/background/2.jpg';

if (class_exists('\Elementor\Plugin') and $data->get('tpl-type') == 'e' and $data->get('tpl-elementor')) {
    echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display($data->get('tpl-elementor'));
} else {
    ?>
	
    <!--Error Section-->
    <section class="error-section" <?php if($error_page_img): ?>style="background-image:url(<?php echo esc_url($error_page_img); ?>)"<?php endif; ?>>
    	<div class="auto-container">
        	<div class="content">
            	<h1><?php echo wp_kses( $options->get( 'error_page_title' ), $allowed_html ) ? wp_kses( $options->get( 'error_page_title' ), $allowed_html ) : esc_html_e( '404', 'sawmall' ); ?></h1>
                <h2><?php echo wp_kses( $options->get( 'error_page_tagline' ), $allowed_html ) ? wp_kses( $options->get( 'error_page_tagline' ), $allowed_html ) : esc_html_e( 'Oops! That page can’t be found', 'sawmall' ); ?></h2>
                <div class="text"><?php echo wp_kses($options->get('404-page-text'), $allowed_html) ? wp_kses($options->get('404-page-text'), $allowed_html) : $text; ?></div>
                <?php if ($options->get('back_home_btn', true)) : ?>
                <a href="<?php echo(home_url('/')); ?>" class="theme-btn btn-style-one"><span class="txt"><?php echo wp_kses($options->get('back_home_btn_label'), $allowed_html) ? wp_kses($options->get('back_home_btn_label'), $allowed_html) : esc_html_e('Go To Home Page', 'sawmall'); ?></span></a>
            	<?php endif; ?>
            </div>
        </div>
    </section>
    <!--End Error Section-->
    
<?php
}
get_footer(); ?>
