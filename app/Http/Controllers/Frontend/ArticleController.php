<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('cari');
        $categorySlug = $request->query('kategori');

        $categories = ArticleCategory::withCount(['articles' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->get();

        $articles = Article::with(['category', 'author'])
            ->published()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug, function ($query, $categorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('frontend.articles.index', compact('articles', 'categories', 'search', 'categorySlug'));
    }

    public function show(string $slug): View
    {
        $article = Article::with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $article->increment('views_count');

        $relatedArticles = Article::with('category')
            ->published()
            ->where('article_category_id', $article->article_category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontend.articles.show', compact('article', 'relatedArticles'));
    }
}