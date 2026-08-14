<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $data = gallery::all();

        return view('gallery', compact('data'));
    }
}
