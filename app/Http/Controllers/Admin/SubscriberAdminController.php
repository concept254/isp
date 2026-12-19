<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberAdminController extends Controller
{
    public function index(Request $request)
    {
        $subs = Subscriber::when(trim((string) $request->query('q')), fn ($q, $t) => $q->where('email', 'like', "%$t%")->orWhere('name', 'like', "%$t%"))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.subscribers', [
            'subs' => $subs,
            'activeCount' => Subscriber::where('is_active', true)->count(),
            'totalCount' => Subscriber::count(),
        ]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Name', 'Active', 'Subscribed at']);
            Subscriber::orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $s) {
                    fputcsv($out, [$s->email, $s->name, $s->is_active ? 'yes' : 'no', optional($s->subscribed_at)->toDateTimeString()]);
                }
            });
            fclose($out);
        }, 'subscribers-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function toggle(Subscriber $subscriber)
    {
        $subscriber->update(['is_active' => ! $subscriber->is_active]);

        return back()->with('success', 'Subscriber updated.');
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Subscriber removed.');
    }
}
