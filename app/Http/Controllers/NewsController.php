<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{

    public function index()
    {
        $news = News::where('status', 'published')
                ->latest()
                ->paginate(6);
        return view('news.index', compact('news'));
    }
    public function detail($id)
    {
        $news = News::findOrFail($id);
        return view('news.news_details', compact('news'));
    }

}
