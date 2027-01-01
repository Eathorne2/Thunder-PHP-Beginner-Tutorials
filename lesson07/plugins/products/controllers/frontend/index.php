<?php

namespace Products;

use Core\Request;

defined('ROOTPATH') or die('Direct script access denied');

$request = new Request;

set_value([
    'title' => get_context()->name ?? 'Products',
    'message' => 'Your controller and view are connected.',
]);
