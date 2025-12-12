<?php

namespace App\Strategies;

class PercentageDiscountStrategy implements StrategyInterface
{

    private $percent;

    public function __construct($percent) {
        $this->percent = $percent;
    }

    public function applyDiscount($price) {
        return $price - ($price * ($this->percent / 100));
    }
}