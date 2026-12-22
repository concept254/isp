<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $this->seo('Your Cart | ISP Technologies SA');

        return view('cart', ['cart' => Cart::summary()]);
    }

    public function mini()
    {
        return response()->json(['count' => Cart::count()]);
    }

    public function add(Request $request)
    {
        $data = $request->validate(['product_id' => 'required|integer', 'qty' => 'nullable|integer|min:1|max:99']);
        $product = Product::active()->find($data['product_id']);

        if (! $product || $product->current_price === null) {
            $msg = 'This item is price on request. Please use the Request price button.';

            return $request->expectsJson() ? response()->json(['ok' => false, 'message' => $msg], 422) : back()->with('error', $msg);
        }
        $inCart = Cart::currency();
        if ($inCart && $inCart !== $product->currency) {
            $msg = 'Your cart already contains items priced in '.$inCart.'. Please complete that order or clear your cart before adding items priced in '.$product->currency.'.';

            return $request->expectsJson() ? response()->json(['ok' => false, 'message' => $msg], 422) : back()->with('error', $msg);
        }
        if ($product->stock_qty < 1) {
            $msg = 'Sorry, this item is out of stock. Request a quote and we will advise on availability.';

            return $request->expectsJson() ? response()->json(['ok' => false, 'message' => $msg], 422) : back()->with('error', $msg);
        }

        Cart::add($product->id, (int) ($data['qty'] ?? 1));
        $msg = $product->name.' added to your cart.';

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg, 'count' => Cart::count()])
            : back()->with('success', $msg);
    }

    public function update(Request $request)
    {
        foreach ((array) $request->input('qty', []) as $id => $qty) {
            Cart::set((int) $id, (int) $qty);
        }

        return redirect()->route('cart')->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        Cart::remove((int) $request->input('product_id'));

        return redirect()->route('cart')->with('success', 'Item removed.');
    }
}
