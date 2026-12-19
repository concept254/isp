<?php

namespace App\Http\Controllers;

use App\Support\Art;

class ArtController extends Controller
{
    public function show(string $kind, int $seed)
    {
        return response(Art::svg($kind, $seed), 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=604800',
        ]);
    }
}
