<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PageView;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'activity');
        $q = trim((string) $request->query('q'));

        if ($tab === 'visits') {
            $rows = PageView::when($q, fn ($x) => $x->where('path', 'like', "%$q%")->orWhere('ip', 'like', "%$q%"))->latest('created_at')->paginate(30)->withQueryString();
        } else {
            $rows = ActivityLog::with('user')->when($q, fn ($x) => $x->where('action', 'like', "%$q%")->orWhere('description', 'like', "%$q%"))->latest()->paginate(30)->withQueryString();
        }

        return view('admin.logs', compact('rows', 'tab', 'q'));
    }
}
