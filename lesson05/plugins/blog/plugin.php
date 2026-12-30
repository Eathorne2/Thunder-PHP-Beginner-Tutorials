<?php

namespace Blog;

defined('ROOTPATH') or die('Direct script access denied');

require_once plugin_path('functions.php');

add_action('controller', function () {
    require plugin_path('controllers/frontend/index.php');
}, 10, 'blog.index');

add_action('view', function () {
    require current_look('frontend/home.php');
}, 10, 'blog.index');

add_action('controller', function (array $data = []) {
    require plugin_path('controllers/frontend/posts.php');
}, 10, 'blog.index');

add_action('view', function (array $data = []) {
    require current_look('frontend/posts.php');
}, 10, 'blog.index');

add_action('controller', function (array $data = []) {
    require plugin_path('controllers/frontend/featured.php');
}, 10, 'blog.index');

add_action('view', function (array $data = []) {
    require current_look('frontend/featured.php');
}, 10, 'blog.index');



add_action('before_controller', function () {
    
    dd(plugin_id() . ': before_controller');
});

add_action('controller', function () {
    
    dd(plugin_id() . ': controller');
});

add_action('view', function () {
    
    dd(plugin_id() . ': view');
});
