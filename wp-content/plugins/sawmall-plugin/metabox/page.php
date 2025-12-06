<?php
return array(
    'title'      => 'Sawmall Setting',
    'id'         => 'sawmall_meta',
    'icon'       => 'el el-cogs',
    'position'   => 'normal',
    'priority'   => 'core',
    'post_types' => array( 'page', 'post', 'sawmall_service', 'sawmall_project', 'product' ),
    'sections'   => array(
        require_once SAWMALLPLUGIN_PLUGIN_PATH . '/metabox/header.php',
        require_once SAWMALLPLUGIN_PLUGIN_PATH . '/metabox/banner.php',
        require_once SAWMALLPLUGIN_PLUGIN_PATH . '/metabox/sidebar.php',
        require_once SAWMALLPLUGIN_PLUGIN_PATH . '/metabox/footer.php',
    ),
);
