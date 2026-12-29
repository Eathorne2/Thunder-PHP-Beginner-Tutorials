<?php

namespace Plugin2;

use Core\Request;

defined('ROOTPATH') or die('Direct script access denied');

$request = new Request;

set_value([
    'title' => get_context()->name ?? 'Plugin2',
    'message' => 'Your controller and view are connected.',
]);
