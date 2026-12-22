<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Payments\PaymentGateway;
use App\Support\Cart;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function gateway(): PaymentGateway
    {
        $class = config('shop.gateways.'.config('shop.gateway'), \App\Payments\ManualInvoiceGateway::class);

        return app($class);
    }

    public function show()
    {
        $cart = Cart::summary();
        if ($cart['lines']->isEmpty()) {
            return redirect()->route('products')->with('error', 'Your cart is empty. Add something first.');
        }
        $this->seo('Checkout | ISP Technologies SA');

        return view('checkout', ['cart' => $cart, 'gateway' => $this->gateway(), 'user' => auth()->user()]);
    }

    public function store(Request $request)
    {
        $cart = Cart::summary();
        if ($cart['lines']->isEmpty()) {
            return redirect()->route('products')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'required|string|max:40',
            'company' => 'nullable|string|max:160',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:120',
            'country' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:2000',
            'payment_choice' => ['nullable', 'string', 'in:'.implode(',', array_keys(config('shop.payment_methods', [])))],
            'website' => 'prohibited', // honeypot
        ]);

        unset($data['website']);

        $order = DB::transaction(function () use ($data, $cart) {
            $order = Order::create($data + [
                'reference' => 'ISP-'.now()->format('ymd').'-'.strtoupper(Str::random(4)),
                'user_id' => auth()->id(),
                'subtotal' => $cart['subtotal'],
                'currency' => $cart['currency'],
                'has_quote_items' => $cart['has_quote'],
                'payment_method' => $this->gateway()->key(),
            ]);
            foreach ($cart['lines'] as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'name' => $line->product->name,
                    'sku' => $line->product->sku,
                    'price' => $line->unit,
                    'qty' => $line->qty,
                ]);
                $line->product->update(['stock_qty' => max(0, $line->product->stock_qty - $line->qty)]);
            }

            return $order;
        });

        $order->load('items');
        $redirect = $this->gateway()->charge($order);

        Notifier::admin('New order '.$order->reference.' from '.$order->name, 'emails.order-admin', ['order' => $order], $order->email);
        Notifier::send($order->email, 'Your ISP Technologies order '.$order->reference, 'emails.order-customer', ['order' => $order]);
        ActivityLog::record('order.created', 'Order '.$order->reference.' placed by '.$order->email);

        Cart::clear();
        session(['last_order' => $order->reference]);

        return $redirect ? redirect()->away($redirect) : redirect()->route('checkout.complete', $order->reference);
    }

    public function complete(string $reference)
    {
        abort_unless(session('last_order') === $reference || (auth()->check() && Order::where('reference', $reference)->where('user_id', auth()->id())->exists()), 404);
        $order = Order::with('items')->where('reference', $reference)->firstOrFail();
        $this->seo('Order received | ISP Technologies SA');

        return view('order-complete', compact('order'));
    }
}
