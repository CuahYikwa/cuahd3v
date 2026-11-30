<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $owner = User::where('role', 'admin')->where('is_active', true)->first();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.pages.about', compact('owner', 'categories'));
    }

    public function contact(): View
    {
        return view('frontend.pages.contact');
    }
}