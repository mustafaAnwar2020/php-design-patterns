<?php

namespace App\Builders;

interface InvoiceBuilder
{
    public function setNumber($number);
    public function setCustomer($customer);
    public function addItem($name, $price);
    public function setDiscount($amount);
    public function setTax($percent);
    public function build();
}
