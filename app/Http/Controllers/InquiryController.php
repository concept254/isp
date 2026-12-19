<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Service;
use App\Support\Notifier;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:service,product,price',
            'service_id' => 'nullable|integer|exists:services,id',
            'product_id' => 'nullable|integer|exists:products,id',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:160',
            'message' => 'required|string|max:4000',
            'website' => 'prohibited',
        ]);

        unset($data['website']);

        $subject = match ($data['type']) {
            'service' => 'Service enquiry: '.optional(Service::find($data['service_id'] ?? 0))->title,
            'product' => 'Product enquiry: '.optional(Product::find($data['product_id'] ?? 0))->name,
            default => 'Price request: '.optional(Product::find($data['product_id'] ?? 0))->name,
        };

        $inquiry = Inquiry::create($data + ['subject' => $subject, 'user_id' => auth()->id()]);
        $inquiry->load(['service', 'product']);

        Notifier::admin('New enquiry: '.$subject, 'emails.inquiry-admin', ['inquiry' => $inquiry], $inquiry->email);
        Notifier::send($inquiry->email, 'We received your enquiry', 'emails.inquiry-customer', ['inquiry' => $inquiry]);

        return back()->with('success', 'Thank you! Your enquiry has been sent and a copy emailed to you. We will get back to you shortly.');
    }
}
