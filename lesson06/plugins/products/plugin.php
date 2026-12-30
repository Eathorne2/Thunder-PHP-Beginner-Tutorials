<?php

namespace Products;

defined('ROOTPATH') or die("Direct script access denied");

add_action('view', function($data)
{
    $products = [
        1 => 'Laptop',
        2 => 'Keyboard',
        3 => 'Mouse',
        4 => 'Monitor',
        5 => 'Printer'
    ];

    ?>
    
    <h1>All Products</h1>

    <a href="<?= esc(route_url('products.add')) ?>">
        Add Product
    </a>

    <hr>

    <?php foreach($products as $id => $name): ?>

        <p>
            <?= esc($name) ?>

            <a href="<?= esc(route_url(
                'products.edit',
                ['id' => $id]
            )) ?>">
                Edit
            </a>
        </p>

    <?php endforeach; ?>

    <?php

}, 10, 'products.index');


add_action('view', function($data)
{
    echo "<h1>Add Product</h1>";

    if(is_route('products.add'))
    {
        echo "You are adding a product";
    }

});


add_action('view', function($data)
{
    $products = [
        1 => 'Laptop',
        2 => 'Keyboard',
        3 => 'Mouse',
        4 => 'Monitor',
        5 => 'Printer'
    ];

    $id = get_param('id');

    if(!isset($products[$id]))
    {
        http_response_code(404);

        echo "<h1>Product not found</h1>";
        return;
    }

    $product = $products[$id];

    echo "<h1>Edit Product</h1>";

    echo "<input type='text' value='" . esc($product) . "'>";

}, 10, 'products.edit');