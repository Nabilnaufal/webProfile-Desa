<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Pemerintahan;

class PemerintahanController extends Controller
{
    public function index()
    {
        $kabinet = Pemerintahan::getSorted();

        return view('government', compact('kabinet'));
    }
}
