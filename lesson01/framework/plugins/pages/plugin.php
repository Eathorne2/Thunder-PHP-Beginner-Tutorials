<?php


add_action('view',function(){

	require 'views/home.php';

},route:'pages.home');


add_action('view',function(){

	require 'views/about.php';

},route:'pages.about');


add_action('view',function(){

	require 'views/contact.php';

},route:'pages.contact');


add_action('view',function(){

	require 'views/search.php';

},route:'pages.search');


add_action('view',function(){

	require 'views/blog.php';

},route:'pages.blog');


add_action('view',function(){

	require 'views/single-blog.php';

},route:'pages.single-blog');


