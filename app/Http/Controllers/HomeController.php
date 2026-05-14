<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $featuredProducts = Product::published()
            ->with('category')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $latestArticles = Article::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.home', compact('featuredProducts', 'latestArticles'));
    }
}
