<?php

return [
    // Register payment gateways here. Add your own class implementing App\Payments\PaymentGateway.
    'gateways' => [
        'invoice' => \App\Payments\ManualInvoiceGateway::class,
    ],

    'gateway' => env('PAYMENT_GATEWAY', 'invoice'),

    // Payment methods offered at checkout (informational until a live gateway is connected).
    // 'currencies' limits a method to orders in that currency.
    'payment_methods' => [
        'mpesa' => ['label' => 'M-Pesa', 'icon' => 'fa-solid fa-mobile-screen-button', 'currencies' => ['MZN']],
        'emola' => ['label' => 'e-Mola', 'icon' => 'fa-solid fa-mobile-screen-button', 'currencies' => ['MZN']],
        'mkesh' => ['label' => 'Mkesh', 'icon' => 'fa-solid fa-mobile-screen-button', 'currencies' => ['MZN']],
        'card' => ['label' => 'Visa / Mastercard', 'icon' => 'fa-regular fa-credit-card', 'currencies' => ['MZN', 'ZAR']],
        'bank' => ['label' => 'Bank transfer / EFT', 'icon' => 'fa-solid fa-building-columns', 'currencies' => ['MZN', 'ZAR']],
        'invoice' => ['label' => 'Request an invoice', 'icon' => 'fa-solid fa-file-invoice', 'currencies' => ['ZAR']],
    ],
];
