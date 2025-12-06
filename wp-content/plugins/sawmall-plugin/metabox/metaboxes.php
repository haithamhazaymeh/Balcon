<?php
if (! function_exists("sawmall_add_metaboxes")) {
    function sawmall_add_metaboxes($metaboxes)
    {
        $directories_array = array(
            'page.php',
            'projects.php',
            'service.php',
            'team.php',
            'testimonials.php',
            'event.php'
        );
        foreach ($directories_array as $dir) {
            $metaboxes[] = require_once(SAWMALLPLUGIN_PLUGIN_PATH . '/metabox/' . $dir);
        }

        return $metaboxes;
    }

    add_action("redux/metaboxes/sawmall_options/boxes", "sawmall_add_metaboxes");
}
