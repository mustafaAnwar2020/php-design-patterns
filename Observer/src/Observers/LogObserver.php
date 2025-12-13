<?php

namespace App\Observers;

use App\Observers\ObserverInterface;


class LogObserver implements ObserverInterface
{
    public function update(string $event, mixed $data = null): void
    {
        echo "Log: {$event} happened\n";
    }
}
