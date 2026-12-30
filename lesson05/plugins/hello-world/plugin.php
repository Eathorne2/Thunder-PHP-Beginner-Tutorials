<?php

namespace HelloWorld;

defined('ROOTPATH') or die("Direct script access denied");

add_action('controller', function($data)
{
	require plugin_path('controllers/frontend/index.php');
});

add_action('view', function($data)
{
    include current_look('frontend/index.view.php');
});


add_action('before_controller', function () {
    
    dd(plugin_id() . ': before_controller');
});

add_action('controller', function () {
    
    dd(plugin_id() . ': controller');
});

add_action('view', function () {
    
    dd(plugin_id() . ': view');
});
