<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\PageView;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $views = PageView::where('created_at', '>=', $days->first())
            ->select(DB::raw('DATE(created_at) as d'), DB::raw('count(*) as c'), DB::raw('count(distinct session_id) as u'))
            ->groupBy('d')->get()->keyBy('d');

        $orders = Order::where('created_at', '>=', $days->first())
            ->select(DB::raw('DATE(created_at) as d'), DB::raw('count(*) as c'))->groupBy('d')->get()->keyBy('d');

        $sections = PageView::where('created_at', '>=', now()->subDays(30))
            ->select('section', DB::raw('count(*) as c'))->groupBy('section')->orderByDesc('c')->take(8)->get();

        $topPages = PageView::where('created_at', '>=', now()->subDays(30))
            ->select('path', DB::raw('count(*) as c'))->groupBy('path')->orderByDesc('c')->take(8)->get();

        return view('admin.dashboard', [
            'stats' => [
                ['Visits today', PageView::where('created_at', '>=', today())->count(), 'fa-solid fa-eye', 'gold'],
                ['Unique visitors today', PageView::where('created_at', '>=', today())->distinct('session_id')->count('session_id'), 'fa-solid fa-user-group', 'sky'],
                ['Pending orders', Order::where('status', 'pending')->count(), 'fa-solid fa-cart-shopping', 'rose'],
                ['Open tickets', Ticket::whereIn('status', ['open', 'pending'])->count(), 'fa-solid fa-life-ring', 'amber'],
                ['New enquiries', Inquiry::where('status', 'new')->count(), 'fa-solid fa-envelope', 'violet'],
                ['Clients awaiting activation', User::where('role', 'client')->where('is_active', false)->count(), 'fa-solid fa-user-clock', 'orange'],
                ['Active subscribers', Subscriber::where('is_active', true)->count(), 'fa-solid fa-paper-plane', 'emerald'],
                ['Products in stock', Product::where('stock_qty', '>', 0)->count().' / '.Product::count(), 'fa-solid fa-boxes-stacked', 'slate'],
            ],
            'chartVisits' => [
                'labels' => $days->map(fn ($d) => $d->format('d M'))->all(),
                'views' => $days->map(fn ($d) => (int) ($views[$d->format('Y-m-d')]->c ?? 0))->all(),
                'visitors' => $days->map(fn ($d) => (int) ($views[$d->format('Y-m-d')]->u ?? 0))->all(),
                'orders' => $days->map(fn ($d) => (int) ($orders[$d->format('Y-m-d')]->c ?? 0))->all(),
            ],
            'chartSections' => ['labels' => $sections->pluck('section')->map(fn ($s) => ucfirst($s))->all(), 'data' => $sections->pluck('c')->all()],
            'topPages' => $topPages,
            'lowStock' => Product::where('is_active', true)->where('stock_qty', '<=', 5)->orderBy('stock_qty')->take(8)->get(),
            'recentOrders' => Order::latest()->take(6)->get(),
            'recentTickets' => Ticket::with('user')->latest('updated_at')->take(6)->get(),
            'pendingUsers' => User::where('role', 'client')->where('is_active', false)->latest()->take(5)->get(),
        ]);
    }

    public function monitor()
    {
        return view('admin.monitor');
    }

    public function live()
    {
        $since = now()->subMinutes(5);
        $recent = PageView::where('created_at', '>=', $since);

        $bySection = (clone $recent)->select('section', DB::raw('count(distinct session_id) as visitors'), DB::raw('count(*) as views'))
            ->groupBy('section')->orderByDesc('visitors')->get();

        $minutes = collect(range(29, 0))->map(fn ($i) => now()->subMinutes($i)->startOfMinute());
        $perMin = PageView::where('created_at', '>=', $minutes->first())->get(['created_at'])
            ->groupBy(fn ($v) => $v->created_at->format('H:i'))->map->count();

        return response()->json([
            'online' => (clone $recent)->distinct('session_id')->count('session_id'),
            'views_5m' => (clone $recent)->count(),
            'today' => PageView::where('created_at', '>=', today())->count(),
            'today_unique' => PageView::where('created_at', '>=', today())->distinct('session_id')->count('session_id'),
            'sections' => $bySection,
            'series' => ['labels' => $minutes->map->format('H:i')->all(), 'data' => $minutes->map(fn ($m) => (int) ($perMin[$m->format('H:i')] ?? 0))->all()],
            'recent' => PageView::latest('created_at')->take(15)->get()->map(fn ($v) => [
                'time' => $v->created_at->format('H:i:s'), 'path' => $v->path, 'section' => $v->section,
                'who' => $v->user_id ? 'Client #'.$v->user_id : 'Visitor',
                'ip' => preg_replace('/\.\d+$/', '.xxx', (string) $v->ip),
            ]),
            'orders_pending' => Order::where('status', 'pending')->count(),
            'tickets_open' => Ticket::whereIn('status', ['open', 'pending'])->count(),
        ]);
    }
}
