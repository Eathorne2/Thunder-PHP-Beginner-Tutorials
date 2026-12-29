<?php

namespace Plugin1;

use Core\Request;

defined('ROOTPATH') or die('Direct script access denied');

$request = new Request;

set_value([
    'title' => get_context()->name ?? 'Plugin1',
    'message' => 'Your controller and view are connected.',
]);
