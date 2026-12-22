<?php

namespace Database\Seeders;

use App\Models\PageBanner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        // key => [label, default artwork, default intro (null = page supplies its own)]
        $rows = [
            'home'     => ['Home page', 'chip'],
            'about'    => ['About us', 'globe'],
            'services' => ['Services', 'shield'],
            'service'  => ['Single service page (default)', 'shield'],
            'shop'     => ['Shop and categories', 'laptop'],
            'brands'   => ['Brands and Our Brand', 'chip'],
            'track'    => ['Track an order', 'truck'],
            'specials' => ['Specials', 'chart'],
            'product'  => ['Single product page (default)', 'chip'],
            'cart'     => ['Cart', 'box'],
            'checkout' => ['Checkout', 'lock'],
            'order'    => ['Order confirmation', 'truck'],
            'news'     => ['Tech news', 'cloud'],
            'article'  => ['News article (default)', 'doc'],
            'gallery'  => ['Gallery', 'monitor'],
            'faqs'     => ['FAQs', 'doc'],
            'support'  => ['Support centre', 'tools'],
            'contact'  => ['Contact', 'globe'],
            'search'   => ['Search results', 'chip'],
            'account'  => ['Client account area', 'lock'],
            'auth'     => ['Login, register and password pages', 'lock'],
            'page'     => ['Legal and other info pages', 'doc'],
            'error'    => ['Error pages (404, 403)', 'router'],
        ];
        $i = 0;
        foreach ($rows as $key => [$label, $art]) {
            PageBanner::firstOrCreate(['key' => $key], ['label' => $label, 'image' => 'art:'.$art, 'overlay' => 80, 'sort' => $i++]);
        }
    }
}
