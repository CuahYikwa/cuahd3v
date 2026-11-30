<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)
            ->with(['publishedServices' => function ($query) {
                $query->orderBy('sort_order')->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('frontend.services.index', compact('categories'));
    }

    public function show(string $slug): View
    {
        $service = Service::with('category')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedServices = Service::with('category')
            ->published()
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('frontend.services.show', compact('service', 'relatedServices'));
    }
}