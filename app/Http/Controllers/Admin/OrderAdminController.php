<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Support\Notifier;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when(trim((string) $request->query('q')), fn ($q, $t) => $q->where(fn ($w) => $w->where('reference', 'like', "%$t%")->orWhere('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items.product', 'user')]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'payment_status' => 'required|in:unpaid,paid,refunded',
            'admin_notes' => 'nullable|string|max:3000',
            'notify' => 'nullable|boolean',
        ]);

        $old = $order->status;
        // restock when cancelling, re-reserve when un-cancelling
        if ($old !== 'cancelled' && $data['status'] === 'cancelled') {
            foreach ($order->items as $i) {
                $i->product?->increment('stock_qty', $i->qty);
            }
        } elseif ($old === 'cancelled' && $data['status'] !== 'cancelled') {
            foreach ($order->items as $i) {
                $i->product?->update(['stock_qty' => max(0, $i->product->stock_qty - $i->qty)]);
            }
        }

        $order->update(['status' => $data['status'], 'payment_status' => $data['payment_status'], 'admin_notes' => $data['admin_notes'] ?? null]);
        ActivityLog::record('order.updated', $order->reference.' set to '.$data['status'].' / '.$data['payment_status']);

        if ($request->boolean('notify') && $old !== $data['status']) {
            Notifier::send($order->email, 'Update on your order '.$order->reference, 'emails.order-status', ['order' => $order->load('items')]);
        }

        return back()->with('success', 'Order updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.orders')->with('success', 'Order deleted.');
    }
}
