<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Page;
use App\Models\Product;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $products = Product::published()->select('slug', 'updated_at')->orderBy('sort_order')->get();
        $articles = Article::published()->select('slug', 'updated_at', 'published_at')->orderByDesc('published_at')->get();
        $pages    = Page::where('is_published', true)->select('slug', 'updated_at')->get();

        $content = view('sitemap', compact('products', 'articles', 'pages'))->render();

        return response($content, 200)->header('Content-Type', 'application/xml');
    }
}
