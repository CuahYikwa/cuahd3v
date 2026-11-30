<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->withCount('publishedServices')
            ->orderBy('sort_order')
            ->get();

        $featuredServices = Service::with('category')
            ->published()
            ->featured()
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        if ($featuredServices->isEmpty()) {
            $featuredServices = Service::with('category')
                ->published()
                ->orderBy('sort_order')
                ->take(6)
                ->get();
        }

        $latestPortfolios = Portfolio::with('category')
            ->published()
            ->orderByDesc('is_featured')
            ->orderByDesc('project_date')
            ->take(3)
            ->get();

        $latestArticles = Article::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontend.pages.home', compact(
            'categories',
            'featuredServices',
            'latestPortfolios',
            'latestArticles'
        ));
    }
}