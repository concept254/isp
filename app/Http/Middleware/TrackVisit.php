<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;

class TrackVisit
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if ($request->isMethod('GET')
                && ! $request->ajax()
                && ! $request->expectsJson()
                && $response->getStatusCode() < 400
                && ! $request->is('admin*', 'art/*', 'up', 'search/suggest', 'cart/mini')
                && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
                $ua = (string) $request->userAgent();
                if (! preg_match('/bot|crawl|spider|slurp|monitor|curl|wget/i', $ua)) {
                    $seg = $request->segment(1) ?: 'home';
                    PageView::create([
                        'path' => '/'.ltrim($request->path(), '/'),
                        'section' => $seg,
                        'user_id' => $request->user()?->id,
                        'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                        'ip' => $request->ip(),
                        'user_agent' => mb_substr($ua, 0, 300),
                        'referrer' => mb_substr((string) $request->headers->get('referer'), 0, 500),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // never break a page because of analytics
        }

        return $response;
    }
}
