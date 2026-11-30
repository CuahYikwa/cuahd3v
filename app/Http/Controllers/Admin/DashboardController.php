<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'services' => Service::count(),
            'categories' => Category::count(),
            'portfolios' => Portfolio::count(),
            'articles' => Article::count(),
            'messages_total' => Message::count(),
            'messages_unread' => Message::where('status', 'unread')->count(),
        ];

        $recentMessages = Message::latest()
            ->take(5)
            ->get();

        $recentServices = Service::with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentArticles = Article::with('category')
            ->latest()
            ->take(4)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'recentMessages',
            'recentServices',
            'recentArticles'
        ));
    }
}