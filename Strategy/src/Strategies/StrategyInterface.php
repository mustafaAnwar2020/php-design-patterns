<?php

namespace App\Strategies;

interface StrategyInterface
{
    public function applyDiscount($price);
}