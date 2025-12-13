<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Order;
use App\Observers\EmailObserver;
use App\Observers\SmsObserver;
use App\Observers\LogObserver;

$order = new Order();

$order->attach(new EmailObserver());
$order->attach(new SmsObserver());
$order->attach(new LogObserver());

$order->create([
    'id' => 1001,
    'total' => 500
]);
