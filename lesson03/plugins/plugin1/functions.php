<?php

namespace Plugin1;

defined('ROOTPATH') or die('Direct script access denied');

function plugin_title(): string
{
    return get_context()->name ?? 'Plugin1';
}
