<?php

namespace App\Observers;

use App\Observers\ObserverInterface;

class SmsObserver implements ObserverInterface
{
    public function update(string $event, mixed $data = null): void
    {
        if ($event === 'order.created') {
            echo "SMS sent for order #" . $data['id'] . "\n";
        }
    }
}
