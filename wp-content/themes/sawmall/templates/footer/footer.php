<?php
/**
 * Footer Template  File
 *
 * @package SAWMALL
 * @author  Webiane
 * @version 1.0
 */

$options = sawmall_WSH()->option();
$back    = $options->get('footer_background');
$back    = sawmall_set($back, 'url', SAWMALL_URI . 'assets/images/parallax.png');
$s_type = '';
$e_tpl = '';

if (is_singular()) {
    $s_type = get_post_meta($page_id, 'footer_source_type', true);
    $e_tpl  = get_post_meta($page_id, 'footer_elementor_template', true);
}
if ($s_type !== 'e') {
    $s_type = $options->get('footer_source_type');
    $e_tpl = $options->get('footer_elementor_template');
}

if (class_exists('\Elementor\Plugin') and $s_type == 'e' and $e_tpl) {
    echo Elementor\Plugin::instance()->frontend->get_builder_content_for_display($e_tpl);

//return false;
} else {

    do_action('sawmall_main_footer');
}
