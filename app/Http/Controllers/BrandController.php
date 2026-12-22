<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $this->seo('Our Brand & Brands | ISP Technologies', 'Meet Quantum, the ISP Technologies house brand, and the quality brands we supply.');

        return view('brands.index', ['brands' => Brand::active()->get()]);
    }

    public function show(Request $request, string $slug)
    {
        $brand = Brand::active()->where('slug', $slug)->firstOrFail();
        $this->seo($brand->meta_title ?: $brand->name.' | ISP Technologies', $brand->meta_description ?: ($brand->tagline ?: 'Products from '.$brand->name), $brand->image ? $brand->image_url : null);

        $products = $brand->products()->with('category')->orderByDesc('is_featured')->orderBy('name')->paginate(12)->withQueryString();

        return view('brands.show', ['brand' => $brand, 'products' => $products, 'others' => Brand::active()->where('id', '!=', $brand->id)->get()]);
    }
}
