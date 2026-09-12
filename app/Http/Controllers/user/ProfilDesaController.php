<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Pemerintahan;
use App\Models\ProfilDesa;

class ProfilDesaController extends Controller
{
    public function index()
    {
        $data = ProfilDesa::first();
        $kepala_desa = Pemerintahan::where('jabatan', 'kepala desa')->first();
        $kabinet = Pemerintahan::getSorted();

        return view('profile', compact('data', 'kepala_desa', 'kabinet'));
    }
}
