<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'product')->orderBy('name')->get();

        $activeCategory = null;
        if ($request->filled('kategori')) {
            $activeCategory = $categories->firstWhere('slug', $request->kategori);
        }

        $products = Product::published()
            ->with('category')
            ->when($activeCategory, fn($q) => $q->where('category_id', $activeCategory->id))
            ->orderBy('sort_order')
            ->get();

        return view('public.products.index', compact('products', 'categories', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $product = Product::published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::published()
            ->with('category')
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn($q) => $q->where('category_id', $product->category_id))
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('public.products.show', compact('product', 'relatedProducts'));
    }
}
