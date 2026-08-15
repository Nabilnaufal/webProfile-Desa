<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\news;
use App\Models\ProfilDesa;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $home = Setting::first();
        $nama_desa = $home->nama_desa;
        $news = news::latest()->limit(3)->get();

        $data_desa = ProfilDesa::first();

        return view('index', compact('nama_desa', 'home', 'data_desa', 'news'));
    }
}
