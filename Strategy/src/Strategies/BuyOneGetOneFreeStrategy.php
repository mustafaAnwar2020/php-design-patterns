<?php

namespace App\Strategies;

class BuyOneGetOneFreeStrategy implements StrategyInterface
{
    public function applyDiscount($price)
    {
        return $price * 0.5;
    }
}