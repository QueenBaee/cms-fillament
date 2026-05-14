<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'article')->orderBy('name')->get();

        $activeCategory = null;
        if ($request->filled('kategori')) {
            $activeCategory = $categories->firstWhere('slug', $request->kategori);
        }

        $articles = Article::published()
            ->with('category')
            ->when($activeCategory, fn($q) => $q->where('category_id', $activeCategory->id))
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('public.articles.index', compact('articles', 'categories', 'activeCategory'));
    }

    public function show(string $slug)
    {
        $article = Article::published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedArticles = Article::published()
            ->with('category')
            ->where('id', '!=', $article->id)
            ->when($article->category_id, fn($q) => $q->where('category_id', $article->category_id))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }
}
