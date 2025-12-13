<?php

namespace App\Models;

use App\Subjects\SubjectInterface;
use App\Observers\ObserverInterface;

class Order implements SubjectInterface
{
    private array $observers = [];

    public function attach(ObserverInterface $observer): void
    {
        $this->observers[] = $observer;
    }

    public function detach(ObserverInterface $observer): void
    {
        $this->observers = array_filter(
            $this->observers,
            fn ($o) => $o !== $observer
        );
    }

    public function notify(string $event, mixed $data = null): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($event, $data);
        }
    }

    public function create(array $orderData): void
    {
        echo "Order created\n";

        $this->notify('order.created', $orderData);
    }
}
