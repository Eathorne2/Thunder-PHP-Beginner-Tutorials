<?php
namespace Blog;

defined('ROOTPATH') or die('Direct script access denied');
?>
<section class="thunder-plugin-view">
    <h2><?=esc((string)get_val('title', 'Blog'))?></h2>
    <p><?=esc((string)get_val('message1', 'Your view is ready.'))?></p>
</section>
