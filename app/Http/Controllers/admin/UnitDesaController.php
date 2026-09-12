<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\UnitDesa;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UnitDesaController extends Controller
{
    public function index(Request $request): View
    {
        $appSettings = Setting::first();
        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $units = UnitDesa::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('penanggung_jawab', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.units', compact('appSettings', 'units', 'search', 'status'));
    }

    public function create(): View
    {
        $appSettings = Setting::first();

        return view('admin.units-form', compact('appSettings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        UnitDesa::create($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit desa berhasil ditambahkan.');
    }

    public function edit(UnitDesa $unit): View
    {
        $appSettings = Setting::first();

        return view('admin.units-form', compact('appSettings', 'unit'));
    }

    public function update(Request $request, UnitDesa $unit): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            ImageService::delete($unit->foto);
            $data['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit desa berhasil diperbarui.');
    }

    public function destroy(UnitDesa $unit): RedirectResponse
    {
        foreach ($unit->anggota()->pluck('foto') as $foto) {
            ImageService::delete($foto);
        }

        ImageService::delete($unit->foto);
        $unit->delete();

        return redirect()->route('admin.units.index')->with('success', 'Unit desa berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'penanggung_jawab' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
            'program_kerja' => ['nullable', 'string'],
            'status' => ['required', 'in:Aktif,Draft,Arsip'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);
    }
}
