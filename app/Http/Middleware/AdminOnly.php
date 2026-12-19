<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || ! $user->isAdmin()) {
            if (! $user) {
                return redirect()->route('login');
            }
            abort(403, 'Administrator access only.');
        }

        return $next($request);
    }
}
