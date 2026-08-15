<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\news;

class NewsController extends Controller
{
    public function index()
    {
        $data = news::query();
        $data = $data->paginate(10)->withQueryString();

        return view('news', compact('data'));
    }

    public function show(news $news)
    {
        return view('news-detail', compact('news'));
    }
}
