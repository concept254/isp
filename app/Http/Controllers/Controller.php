<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function seo(string $title, ?string $description = null, ?string $image = null): void
    {
        view()->share('seo', [
            'title' => $title,
            'description' => $description,
            'image' => $image,
        ]);
    }
}
