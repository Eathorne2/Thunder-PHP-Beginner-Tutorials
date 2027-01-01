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

    <?php

    if(has_action(plugin_id().'_before_list'))
    {
        
        echo '<hr>';

         do_action(plugin_id().'_before_list');

        echo '<hr>';
    }

    ?>

    <?php foreach($products as $id => $name): ?>

        <p>
            <?= esc($name); 

            do_action('products_after_name', [
                'id'   => $id,
                'name' => $name
            ]);?>

            <a href="<?= esc(route_url(
                'products.edit',
                ['id' => $id]
            )) ?>">
                Edit
            </a>
        </p>

    <?php endforeach; ?>

    <?php do_action('products_after_list');?>

    <?php

}, 10, 'products.index');

add_action('view', function($data)
{
    echo "<footer>Copyright 2027</footer>";

}, 20, 'products.index');


add_action('view', function($data)
{
    echo "<h1>My Online Store</h1>";

}, 5, 'products.index');


add_action('view', function($data)
{
    echo "<p>Welcome to our products page.</p>";

}, 9, 'products.index');


add_action('view', function($data)
{
    echo "<h1>Add Product</h1>";
 
    echo "You are adding a product";
 

},route: 'products.add');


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

