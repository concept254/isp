<?php

namespace App\Payments;

use App\Models\Order;

/**
 * Contract for payment providers. The shop currently uses ManualInvoiceGateway
 * (order is emailed to admin and customer, invoice sent manually).
 *
 * To integrate PayFast, Ozow, Stripe, Yoco etc. later:
 *  1. create a class implementing this interface,
 *  2. set PAYMENT_GATEWAY=yourkey in .env and register it in config/shop.php,
 *  3. return a redirect URL from charge() and handle the webhook with markPaid().
 */
interface PaymentGateway
{
    public function key(): string;

    public function label(): string;

    /** Start a payment. Return a URL to redirect the customer to, or null if no redirect is needed. */
    public function charge(Order $order): ?string;

    /** Called by a webhook/callback once the provider confirms payment. */
    public function markPaid(Order $order, string $reference): void;
}
