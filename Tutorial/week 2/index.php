<?php require_once "functions.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];

    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];

    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
        ["id" => 103, "name" => "Laptop Pro 14", "category" => "Laptops", "price" => 95000, "stock" => 5],
        ["id" => 104, "name" => "Smartphone X", "category" => "Phones", "price" => 65000, "stock" => 0],
        ["id" => 105, "name" => "Bluetooth Speaker", "category" => "Audio", "price" => 4200, "stock" => 8]
    ];
    ?>

    <h2>Exercise 1: Product Categories</h2>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li><?= $category ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 2: Single Product</h2>
    <p>Name: <?= $product["name"] ?></p>
    <p>Price: <?= formatPrice($product["price"]) ?></p>
    <p>Stock: <?= $product["stock"] ?></p>

    <h2>Exercise 4: Product List</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
        </tr>
        <?php foreach ($products as $item): ?>
            <tr>
                <td><?= $item["name"] ?></td>
                <td><?= $item["category"] ?></td>
                <td><?= formatPrice($item["price"]) ?></td>
                <td><?= $item["stock"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Exercise 5: Products Priced Above Rs. 500</h2>
    <?php $expensive = array_filter($products, fn($item) => $item["price"] > 500); ?>
    <ul>
        <?php foreach ($expensive as $item): ?>
            <li><?= $item["name"] ?> &mdash; <?= formatPrice($item["price"]) ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 6: Products With Stock Below 10</h2>
    <?php $lowStock = array_filter($products, fn($item) => $item["stock"] < 10); ?>
    <ul>
        <?php foreach ($lowStock as $item): ?>
            <li><?= $item["name"] ?> &mdash; Stock: <?= $item["stock"] ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 7: Product Names</h2>
    <?php $names = array_map(fn($item) => $item["name"], $products); ?>
    <ul>
        <?php foreach ($names as $name): ?>
            <li><?= $name ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 8: Product Display Strings</h2>
    <?php $displayStrings = array_map(fn($item) => $item["name"] . " - " . formatPrice($item["price"]), $products); ?>
    <ul>
        <?php foreach ($displayStrings as $line): ?>
            <li><?= $line ?></li>
        <?php endforeach; ?>
    </ul>

    <h2>Exercise 9: Total Stock Value</h2>
    <?php $totalValue = array_reduce($products, fn($total, $item) => $total + $item["price"] * $item["stock"], 0); ?>
    <p>Total value of all stock: <?= formatPrice($totalValue) ?></p>

    <h2>Exercise 10: Products In Stock</h2>
    <?php $inStockCount = array_reduce($products, fn($count, $item) => $count + ($item["stock"] > 0 ? 1 : 0), 0); ?>
    <p>Products with stock greater than zero: <?= $inStockCount ?></p>

    <h2>Exercise 11: Reversed Catalogue</h2>
    <?php $reversed = array_reverse($products); ?>
    <ol>
        <?php foreach ($reversed as $item): ?>
            <li><?= $item["name"] ?> (ID: <?= $item["id"] ?>)</li>
        <?php endforeach; ?>
    </ol>
    <p>Original order starts with <?= $products[0]["name"] ?>; reversed order starts with <?= $reversed[0]["name"] ?>.</p>

    <h2>Exercise 12: Formatted Price</h2>
    <p><?= formatPrice(850) ?></p>

    <h2>Exercise 13: Products Priced at or Below Rs. 1000</h2>
    <?php $affordable = getProductsUnderPrice($products, 1000); ?>
    <ul>
        <?php foreach ($affordable as $item): ?>
            <li><?= $item["name"] ?> &mdash; <?= formatPrice($item["price"]) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>