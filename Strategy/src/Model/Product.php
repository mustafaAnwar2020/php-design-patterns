<?php

namespace App\Model;

use App\Context\Context;
use App\Strategies\StrategyInterface;

class Product
{
    public $name;
    public $price;

    private $context;

    public function __construct($name, $price, StrategyInterface $strategy) {
        $this->name = $name;
        $this->price = $price;
        $this->context = new Context($strategy);
    }   

    public function getPrice() {
        return $this->price;
    }

    public function getDiscountedPrice() {
        return $this->context->executeStrategy($this->price);
    }
    
}