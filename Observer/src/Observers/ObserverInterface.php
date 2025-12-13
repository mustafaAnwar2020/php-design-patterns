<?php

namespace App\Observers;

interface ObserverInterface
{
    public function update(string $event, mixed $data = null): void;
}