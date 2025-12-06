<?php
/**
 * Theme config file.
 *
 * @package SAWMALL
 * @author  ThemeKalia
 * @version 1.0
 * changed
 */

if (! defined('ABSPATH')) {
    die('Restricted');
}

$config = array();

$config['default']['sawmall_main_header'][]   = array( 'sawmall_preloader', 98 );
$config['default']['sawmall_main_header'][]   = array( 'sawmall_main_header_area', 99 );

$config['default']['sawmall_main_footer'][]   = array( 'sawmall_preloader', 98 );
$config['default']['sawmall_main_footer'][]   = array( 'sawmall_main_footer_area', 99 );

$config['default']['sawmall_sidebar'][]       = array( 'sawmall_sidebar', 99 );

$config['default']['sawmall_banner'][]        = array( 'sawmall_banner', 99 );


return $config;
