<?php

return [
    // Register payment gateways here. Add your own class implementing App\Payments\PaymentGateway.
    'gateways' => [
        'invoice' => \App\Payments\ManualInvoiceGateway::class,
    ],

    'gateway' => env('PAYMENT_GATEWAY', 'invoice'),
];
