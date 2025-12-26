<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::all();
        $latestNews = News::orderBy('created_at', 'desc')->take(6)->get();
        $categories = NewsCategory::hasNews()->with(['news' => function ($query) {
            $query->with('author')->orderBy('created_at', 'desc')->take(4);
        }])->get();
        return view('pages.home', compact('banners', 'latestNews', 'categories'));
    }
}
