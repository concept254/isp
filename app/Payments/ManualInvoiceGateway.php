<?php

namespace App\Payments;

use App\Models\Order;

class ManualInvoiceGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'invoice';
    }

    public function label(): string
    {
        return 'Invoice / EFT (we will send banking details)';
    }

    public function charge(Order $order): ?string
    {
        return null; // nothing to redirect to: admin processes the order and sends an invoice
    }

    public function markPaid(Order $order, string $reference): void
    {
        $order->update(['payment_status' => 'paid', 'gateway_ref' => $reference]);
    }
}
