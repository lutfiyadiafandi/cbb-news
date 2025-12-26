<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function show($slug)
    {
        $news = News::where('slug', $slug)->first();
        $relatedByCategory = News::where('news_category_id', $news->news_category_id)
            ->where('id', '!=', $news->id)
            ->take(4)
            ->get();
        $relatedByAuthor = News::where('author_id', $news->author_id)
            ->where('id', '!=', $news->id)
            ->take(4)
            ->get();

        return view('pages.news.show', compact('news', 'relatedByCategory', 'relatedByAuthor'));
    }

    public function category($slug)
    {
        $category = NewsCategory::where('slug', $slug)->first();

        return view('pages.news.category', compact('category'));
    }
}
