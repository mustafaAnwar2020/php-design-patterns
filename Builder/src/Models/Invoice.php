<?php

namespace App\Models;

class Invoice
{
    public $number;
    public $customer;
    public $items = [];
    public $discount = 0;
    public $tax = 0;
    public $total = 0;
}
