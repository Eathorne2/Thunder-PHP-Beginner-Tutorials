<?php

defined('ROOTPATH') or die('Direct script access denied');

if (is_route('home') || (page() === route_base() && URL(1) === '')) {
    add_action('view', function () {
        require plugin_path('views/view.php');
    });
}



add_action('before_controller', function () {
    
    dd(plugin_id() . ': before_controller');
});

add_action('controller', function () {
    
    dd(plugin_id() . ': controller');
});

add_action('view', function () {
    
    dd(plugin_id() . ': view');
});
