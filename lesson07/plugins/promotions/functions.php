<?php

namespace Promotions;

defined('ROOTPATH') or die('Direct script access denied');

function plugin_title(): string
{
    return get_context()->name ?? 'Promotions';
}
