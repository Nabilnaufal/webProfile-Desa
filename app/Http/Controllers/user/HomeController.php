<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $home = Setting::first();

        $nama_desa = $home->nama_desa;

        return view('index', compact('nama_desa', 'home'));
    }
}
