<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $services = Service::active()
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%$q%")->orWhere('short', 'like', "%$q%")->orWhere('body', 'like', "%$q%");
            }))
            ->get();

        $this->seo('Our Services | ISP Technologies SA', 'IT remarketing, HDD data erasure, IT decommissioning, asset valuations, asset tracking, logistics, recycling and skills development.');

        return view('services.index', compact('services', 'q'));
    }

    public function show(string $slug)
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $this->seo($service->meta_title ?: $service->title, $service->meta_description ?: $service->short, $service->image_url);

        return view('services.show', ['service' => $service, 'related' => $service->related(), 'all' => Service::active()->get(['id', 'title', 'slug', 'icon'])]);
    }
}
