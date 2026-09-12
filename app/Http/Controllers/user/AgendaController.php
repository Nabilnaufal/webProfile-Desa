<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $appSettings = Setting::first();
        $search = $request->get('search', '');
        $kategori = $request->get('kategori', '');

        $agendas = Agenda::query()
            ->where('tampil_publik', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('judul', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('penyelenggara', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->latest()
            ->get();

        $kategoriList = Agenda::where('tampil_publik', true)
            ->whereNotNull('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('agenda', compact('appSettings', 'agendas', 'search', 'kategori', 'kategoriList'));
    }
}
