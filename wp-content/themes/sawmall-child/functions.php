<?php

add_action( 'wp_enqueue_scripts', 'sawmall_child_enqueue_styles' );

function sawmall_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
}