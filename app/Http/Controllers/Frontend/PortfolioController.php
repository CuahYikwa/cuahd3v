<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->query('kategori');

        $categories = Category::where('is_active', true)
            ->whereHas('portfolios', fn ($q) => $q->where('status', 'published'))
            ->orderBy('sort_order')
            ->get();

        $portfolios = Portfolio::with('category')
            ->published()
            ->when($categorySlug, function ($query, $categorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('project_date')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.portfolios.index', compact('portfolios', 'categories', 'categorySlug'));
    }

    public function show(string $slug): View
    {
        $portfolio = Portfolio::with(['category', 'images'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.portfolios.show', compact('portfolio'));
    }
}