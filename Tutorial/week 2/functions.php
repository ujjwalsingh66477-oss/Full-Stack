<?php

function formatPrice($price)
{
    return "Rs. " . number_format($price);
}

function getProductsUnderPrice($products, $maxPrice)
{
    return array_filter($products, fn($product) => $product["price"] <= $maxPrice);
}