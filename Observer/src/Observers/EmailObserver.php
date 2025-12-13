<?php

namespace App\Observers;

use App\Observers\ObserverInterface;

class EmailObserver implements ObserverInterface
{
    public function update(string $event, mixed $data = null): void
    {
        if ($event === 'order.created') {
            echo "Email sent for order #" . $data['id'] . "\n";
        }

    }
}