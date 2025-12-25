<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\News;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::all();
        $news = News::orderBy('created_at', 'desc')->take(6)->get();
        return view('pages.home', compact('banners', 'news'));
    }
}
