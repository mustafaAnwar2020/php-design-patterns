<?php

namespace App\Director;

use App\Builders\InvoiceBuilder;

class InvoiceDirector
{
    public function buildBasicInvoice(InvoiceBuilder $builder)
    {
        return $builder
            ->setDiscount(0)
            ->setTax(0)
            ->build();
    }

    public function buildFullInvoice(InvoiceBuilder $builder)
    {
        return $builder
            ->setDiscount(50)
            ->setTax(14)
            ->build();
    }
}
