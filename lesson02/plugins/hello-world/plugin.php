<?php

namespace HelloWorld;

defined('ROOTPATH') or die("Direct script access denied");


add_action('view', function(){

	require current_look('frontend/index.php');
});

