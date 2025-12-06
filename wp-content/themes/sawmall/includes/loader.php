<?php


defined('SAWMALL_NAME') or define('SAWMALL_NAME', 'sawmall');

define('SAWMALL_ROOT', get_template_directory() . '/');

require_once get_template_directory() . '/includes/functions/functions.php';
include_once get_template_directory() . '/includes/classes/base.php';
include_once get_template_directory() . '/includes/classes/dotnotation.php';
include_once get_template_directory() . '/includes/classes/header-enqueue.php';
include_once get_template_directory() . '/includes/classes/options.php';
include_once get_template_directory() . '/includes/classes/ajax.php';
include_once get_template_directory() . '/includes/classes/common.php';
include_once get_template_directory() . '/includes/classes/bootstrap_walker.php';
include_once get_template_directory() . '/includes/library/class-tgm-plugin-activation.php';
require_once get_template_directory() . '/includes/library/hook.php';

// Merlin demo import.
require_once get_template_directory() . '/demo-import/class-merlin.php';
require_once get_template_directory() . '/demo-import/merlin-config.php';
require_once get_template_directory() . '/demo-import/merlin-filters.php';

add_action('after_setup_theme', 'sawmall_wp_load', 5);

function sawmall_wp_load()
{
    defined('SAWMALL_URL') or define('SAWMALL_URL', get_template_directory_uri() . '/');
    define('SAWMALL_KEY', '!@#sawmall');
    define('SAWMALL_URI', get_template_directory_uri() . '/');

    if (! defined('SAWMALL_NONCE')) {
        define('SAWMALL_NONCE', 'sawmall_wp_theme');
    }

    ( new \SAWMALL\Includes\Classes\Base )->loadDefaults();
    ( new \SAWMALL\Includes\Classes\Ajax )->actions();
}
