<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $data = gallery::query();
        $data = $data->paginate(10)->withQueryString();

        return view('gallery', compact('data'));
    }
}
