<?php

namespace Plugin2;

defined('ROOTPATH') or die('Direct script access denied');

require_once plugin_path('functions.php');

add_action('controller', function () {
    require plugin_path('controllers/frontend/index.php');
});

add_action('view', function () {
    require current_look('frontend/home.php');
});
