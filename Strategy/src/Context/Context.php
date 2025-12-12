<?php

namespace App\Context;

use App\Strategies\StrategyInterface;

class Context
{
    private $strategy;

    public function __construct(StrategyInterface $strategy)
    {
        $this->strategy = $strategy;
    }

    public function executeStrategy($price)
    {
        return $this->strategy->applyDiscount($price);
    }
}
