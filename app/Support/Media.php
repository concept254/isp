<?php

namespace App\Support;

class Media
{
    /**
     * Resolve an image reference to a URL.
     *  - null            => generated artwork
     *  - "art:laptop"    => generated artwork of that kind
     *  - http(s)://...   => external URL
     *  - anything else   => file under /public
     */
    public static function url(?string $path, string $kind = 'chip', string|int $seed = 1): string
    {
        if (! $path) {
            return route('art', ['kind' => $kind, 'seed' => $seed]);
        }
        if (str_starts_with($path, 'art:')) {
            return route('art', ['kind' => substr($path, 4), 'seed' => $seed]);
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return asset($path);
    }

    public static function upload($file, string $folder): string
    {
        $dir = public_path('uploads/'.$folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = uniqid().'-'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $file->move($dir, $name);

        return 'uploads/'.$folder.'/'.$name;
    }
}
