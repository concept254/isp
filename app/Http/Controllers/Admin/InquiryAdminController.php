<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryAdminController extends Controller
{
    public function index(Request $request)
    {
        $items = Inquiry::with(['service', 'product'])
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->query('type'), fn ($q, $s) => $q->where('type', $s))
            ->when(trim((string) $request->query('q')), fn ($q, $t) => $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%")->orWhere('subject', 'like', "%$t%")))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.inquiries.index', compact('items'));
    }

    public function show(Inquiry $inquiry)
    {
        if ($inquiry->status === 'new') {
            $inquiry->update(['status' => 'open']);
        }

        return view('admin.inquiries.show', ['inquiry' => $inquiry->load(['service', 'product', 'user'])]);
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate(['status' => 'required|in:new,open,closed', 'admin_notes' => 'nullable|string|max:3000']);
        $inquiry->update($data);

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries')->with('success', 'Enquiry deleted.');
    }
}
