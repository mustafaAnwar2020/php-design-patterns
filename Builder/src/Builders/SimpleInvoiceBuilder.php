<?php

namespace App\Builders;

use App\Models\Invoice;

class SimpleInvoiceBuilder implements InvoiceBuilder
{
    private $invoice;

    public function __construct()
    {
        $this->invoice = new Invoice();
    }

    public function setNumber($number)
    {
        $this->invoice->number = $number;
        return $this;
    }

    public function setCustomer($customer)
    {
        $this->invoice->customer = $customer;
        return $this;
    }

    public function addItem($name, $price)
    {
        $this->invoice->items[] = ['item' => $name, 'price' => $price];
        $this->invoice->total += $price;
        return $this;
    }

    public function setDiscount($amount)
    {
        $this->invoice->discount = $amount;
        $this->invoice->total -= $amount;
        return $this;
    }

    public function setTax($percent)
    {
        $this->invoice->tax = $percent;
        $this->invoice->total += ($percent / 100) * $this->invoice->total;
        return $this;
    }

    public function build()
    {
        return $this->invoice;
    }
}
