<?php

namespace App\Strategies;

class NoDiscountStrategy implements StrategyInterface
{
    public function applyDiscount($price)
    {
        return $price;
    }
}
