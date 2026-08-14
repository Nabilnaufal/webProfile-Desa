<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;

class ProfilDesaController extends Controller
{
    public function index()
    {
        $data = ProfilDesa::first();

        return view('admin.profile', compact('data'));
    }

    public function update(Request $request)
    {
        $data = ProfilDesa::first();

        $data->update([
            'judul' => $request->judul,
            'sejarah' => $request->sejarah,
            'total_penduduk' => $request->total_penduduk,
            'total_kepala_keluarga' => $request->total_kepala_keluarga,
            'luas' => $request->luas,
            'layanan_publik' => $request->layanan_publik,
            'dusun' => $request->dusun,
            'kelompok_tani' => $request->kelompok_tani,
            'destinasi_alam' => $request->destinasi_alam,
            'jumlah_umkm' => $request->jumlah_umkm,
        ]);

        return back()->with('succes', 'Data profil desa telah Berhasil di perbarui.');
    }
}
