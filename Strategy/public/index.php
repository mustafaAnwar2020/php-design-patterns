<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Model\Product;
use App\Strategies\NoDiscountStrategy;
use App\Strategies\PercentageDiscountStrategy;
use App\Strategies\BuyOneGetOneFreeStrategy;

echo "No Discount: ";
echo "<br>";
$product = new Product("Keyboard", 100, new NoDiscountStrategy());
echo $product->getDiscountedPrice();
echo "<br>";
echo "Percentage Discount: ";
echo "<br>";
$product = new Product("Keyboard", 100, new PercentageDiscountStrategy(10));
echo $product->getDiscountedPrice();
echo "<br>";
echo "Buy One Get One Free: ";
echo "<br>";
$product = new Product("Keyboard", 100, new BuyOneGetOneFreeStrategy());
echo $product->getDiscountedPrice();
echo "<br>";

