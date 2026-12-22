<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Downloads the product photos from isptech.africa into public/uploads/products and attaches
 * them to the matching Mozambique products. Only fills products that have no image yet,
 * unless --force is given. Run it on a machine that can reach isptech.africa.
 *   php artisan isp:import-images
 */
class ImportMozambiqueImages extends Command
{
    protected $signature = 'isp:import-images {--force : Replace images that are already set}';
    protected $description = 'Download product photos from isptech.africa for the Mozambique products';

    private const BASE = 'https://isptech.africa/media/products/cards/2026/';

    /** product name fragment (lowercase) => path under BASE */
    private const MAP = [
        'locker, 5 compartments' => '09/cacifo_de_vidro_33-card.webp',
        'hp prodesk 600 g3' => '10/desktop_hp_1-card.webp',
        'prodesk 600 g3' => '10/desktop_hp_1-card.webp',
        'latitude e6230' => '09/laptop_14500-card.webp',
        'matebook 14' => '09/images-card.webp',
        'office combo' => '09/combo_designer-card.webp',
        'toner tk-1140' => '09/TK1140-card.webp',
        'toner tk-130' => '09/TK-130-card.webp',
        'toner ce505x' => '09/CE505X-card.webp',
        'toner 505x' => '09/05X__80X-card.webp',
        'canon t03' => '09/T03-card.webp',
        'canon exv50' => '09/EXV53-card.webp',
        'toner 83a' => '09/83A-card.webp',
        'toner 79a' => '09/79A-card.webp',
        'toner cf411a' => '09/411A-card.webp',
        'toner 226a' => '09/226A__052-card.webp',
    ];

    public function handle(): int
    {
        $dir = public_path('uploads/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $done = 0;
        foreach (Product::where('region', 'mz')->get() as $p) {
            if ($p->image && ! $this->option('force')) {
                continue;
            }
            $hit = null;
            foreach (self::MAP as $frag => $path) {
                if (str_contains(strtolower($p->name), $frag)) { $hit = $path; break; }
            }
            if (! $hit) {
                continue;
            }
            $res = Http::timeout(30)->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get(self::BASE.$hit);
            if (! $res->successful()) {
                $this->warn("Skipped {$p->name} ({$res->status()})");
                continue;
            }
            $file = 'mz-'.$p->slug.'.webp';
            file_put_contents($dir.'/'.$file, $res->body());
            $p->update(['image' => 'uploads/products/'.$file]);
            $this->info("Saved {$p->name}");
            $done++;
        }
        $this->info("Done: $done image(s) attached. Run php artisan optimize:clear to refresh caches.");

        return self::SUCCESS;
    }
}
