<?php

namespace Promotions;

defined('ROOTPATH') or die("Direct script access denied");

add_action('products_before_list', function($data)
{
    ?>

    <div style="
        background: #af4646;
        color: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    ">
        <h2>Special Offer!</h2>

        <p>Get 20% off selected products this week.</p>
    </div>

    <?php
});

add_action('products_after_list', function($data)
{
    ?>

    <div style="
        background: #e4e4e4;
        padding: 15px;
        border-radius: 8px;
    ">
        Free delivery on orders above K500.
    </div>

    <?php
});

add_action('products_after_name', function($data)
{
    if($data['id'] == 2)
    {
        echo "<strong style='
            color:white;
            background:#af4646;
            padding:4px 10px;
            margin-left:10px;
            border-radius:5px;
        '>20% OFF</strong>";
    }


});
