<?php

namespace Analytics;

defined('ROOTPATH') or die('Direct script access denied');

require_once plugin_path('functions.php');

add_action('before_controller', function () {
    
    dd(plugin_id() . ': before_controller');
});

add_action('controller', function () {
    
    dd(plugin_id() . ': controller');
});

add_action('view', function () {
    
    dd(plugin_id() . ': view');
});
