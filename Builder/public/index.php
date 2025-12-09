<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Builders\SimpleInvoiceBuilder;
use App\Director\InvoiceDirector;

$builder = new SimpleInvoiceBuilder();
$director = new InvoiceDirector();

$invoice = $builder
    ->setNumber("INV-2025")
    ->setCustomer("Ahmed Ali")
    ->addItem("Keyboard", 500)
    ->addItem("Mouse", 200)
    ->setDiscount(50)
    ->setTax(14)
    ->build();

echo "<pre>";
print_r($invoice);
echo "</pre>";
