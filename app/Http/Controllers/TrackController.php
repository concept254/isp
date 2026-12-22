<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function show()
    {
        $this->seo('Track your order | ISP Technologies', 'Check the status of your ISP Technologies order with your reference number and email.');

        return view('track', ['order' => null, 'searched' => false]);
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['reference' => 'required|string|max:40', 'email' => 'required|email|max:160', 'website' => 'prohibited']);
        $this->seo('Track your order | ISP Technologies');

        $order = Order::with('items')->where('reference', strtoupper(trim($data['reference'])))->whereRaw('LOWER(email) = ?', [strtolower(trim($data['email']))])->first();

        return view('track', ['order' => $order, 'searched' => true]);
    }
}
