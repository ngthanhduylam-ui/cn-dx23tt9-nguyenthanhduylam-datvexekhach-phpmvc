<?php

return [
    'app_name' => 'Dat Ve Xe Khach',
    'base_url' => 'http://localhost/lamdatvexe',
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'dbname' => 'bus_booking_mvc',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
    'ticket_statuses' => ['pending', 'confirmed', 'cancelled'],
    'payment_statuses' => ['unpaid', 'paid'],
];
