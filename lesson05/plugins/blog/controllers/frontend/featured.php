<?php

namespace Blog;

use Core\Request;

defined('ROOTPATH') or die('Direct script access denied');

$request = new Request;

set_value([
    'title' => get_context()->name ?? 'Blog',
    'message1' => 'Featured: Your controller and view are connected.',
]);
