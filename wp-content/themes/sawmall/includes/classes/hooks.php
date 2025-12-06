<?php

namespace SAWMALL\Includes\Classes;

/**
 * Header and Enqueue class
 */
class Hooks
{
    public function __construct()
    {
        add_action('sawmall_main_header', array( $this, 'header' ));
    }

    /**
     * Hook up main headers with different header styles
     *
     * @return void This function returns nothing.
     */
    public function header()
    {
    }
}

/**
 * Footer and Enqueue class
 */
class Hooks
{
    public function __construct()
    {
        add_action('sawmall_main_footer', array( $this, 'footer' ));
    }

    /**
     * Hook up main footer with different footer styles
     *
     * @return void This function returns nothing.
     */
    public function footer()
    {
    }
}
