<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request, bool $specialsOnly = false)
    {
        $effective = DB::raw('COALESCE(sale_price, price)');
        $base = Product::active()->when($specialsOnly, fn ($q) => $q->where('is_special', true));

        $query = (clone $base)->with('category');

        if ($q = trim((string) $request->query('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%$q%")->orWhere('brand', 'like', "%$q%")->orWhere('sku', 'like', "%$q%")->orWhere('short', 'like', "%$q%");
            });
        }
        $region = in_array($request->query('region'), ['za', 'mz'], true) ? $request->query('region') : null;
        if ($region) {
            $query->where('region', $region);
        }
        $category = null;
        if ($slug = $request->query('category')) {
            $category = ProductCategory::where('slug', $slug)->first();
            if ($category) {
                $query->where('product_category_id', $category->id);
            }
        }
        if ($brands = array_filter((array) $request->query('brand'))) {
            $query->whereIn('brand', $brands);
        }
        if ($conds = array_filter((array) $request->query('condition'))) {
            $query->whereIn('condition', $conds);
        }
        if ($request->filled('min')) {
            $query->whereNotNull('price')->where($effective, '>=', (float) $request->query('min'));
        }
        if ($request->filled('max')) {
            $query->whereNotNull('price')->where($effective, '<=', (float) $request->query('max'));
        }
        if ($request->boolean('instock')) {
            $query->where('stock_qty', '>', 0);
        }
        if ($request->boolean('onsale')) {
            $query->whereNotNull('sale_price');
        }

        match ($request->query('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) IS NULL')->orderByRaw('COALESCE(sale_price, price) asc'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) IS NULL')->orderByRaw('COALESCE(sale_price, price) desc'),
            'name' => $query->orderBy('name'),
            default => $query->latest('id'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = ProductCategory::active()->withCount(['products' => fn ($q) => $q->where('is_active', true)->when($specialsOnly, fn ($x) => $x->where('is_special', true))])->get();
        $brandList = (clone $base)->select('brand', DB::raw('count(*) as c'))->whereNotNull('brand')->groupBy('brand')->orderBy('brand')->get();
        $priceMax = (int) ceil(((clone $base)->max('price') ?: 10000) / 1000) * 1000;

        $this->seo(($specialsOnly ? 'Specials' : ($category?->name ?? 'Tech Store')).' | ISP Technologies SA', $specialsOnly ? 'Current specials on refurbished and new technology.' : 'Shop refurbished and new laptops, desktops, monitors, servers, networking, storage and accessories.');

        return view('products.index', [
            'products' => $products, 'categories' => $categories, 'brandList' => $brandList, 'category' => $category,
            'priceMax' => $priceMax, 'specialsOnly' => $specialsOnly, 'totalAll' => (clone $base)->count(),
        ]);
    }

    public function specials(Request $request)
    {
        return $this->index($request, true);
    }

    public function show(string $slug)
    {
        $product = Product::active()->with('category')->where('slug', $slug)->firstOrFail();
        $product->increment('views');
        $this->seo($product->meta_title ?: $product->name, $product->meta_description ?: $product->short, $product->image_url);

        return view('products.show', ['product' => $product, 'related' => $product->related()]);
    }
}
