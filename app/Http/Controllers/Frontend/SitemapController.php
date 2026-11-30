<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $services = Service::published()->latest('updated_at')->get();
        $portfolios = Portfolio::published()->latest('updated_at')->get();
        $articles = Article::published()->latest('updated_at')->get();

        $content = view('frontend.sitemap', compact('services', 'portfolios', 'articles'));

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }
}