<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\UnitDesa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UnitDesaController extends Controller
{
    public function index(Request $request): View
    {
        $appSettings = Setting::first();
        $search = $request->get('search', '');

        $units = UnitDesa::query()
            ->where('status', 'Aktif')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('units', compact('appSettings', 'units', 'search'));
    }

    public function show(UnitDesa $unit): View
    {
        abort_if($unit->status !== 'Aktif', 404);

        $appSettings = Setting::first();
        $anggota = $unit->anggota()
            ->where('status', 'Aktif')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('unit-detail', compact('appSettings', 'unit', 'anggota'));
    }
}
