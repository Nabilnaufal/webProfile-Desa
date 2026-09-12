<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AnggotaUnitDesa;
use App\Models\Setting;
use App\Models\UnitDesa;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnggotaUnitDesaController extends Controller
{
    public function index(UnitDesa $unit): View
    {
        $appSettings = Setting::first();
        $anggota = $unit->anggota()
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.unit-members', compact('appSettings', 'unit', 'anggota'));
    }

    public function create(UnitDesa $unit): View
    {
        $appSettings = Setting::first();

        return view('admin.unit-member-form', compact('appSettings', 'unit'));
    }

    public function store(Request $request, UnitDesa $unit): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['unit_desa_id'] = $unit->id;

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        AnggotaUnitDesa::create($data);

        return redirect()->route('admin.units.members.index', $unit)
            ->with('success', 'Anggota lembaga berhasil ditambahkan.');
    }

    public function edit(UnitDesa $unit, AnggotaUnitDesa $anggota): View
    {
        $anggota = $this->memberForUnit($unit, $anggota);
        $appSettings = Setting::first();

        return view('admin.unit-member-form', compact('appSettings', 'unit', 'anggota'));
    }

    public function update(Request $request, UnitDesa $unit, AnggotaUnitDesa $anggota): RedirectResponse
    {
        $anggota = $this->memberForUnit($unit, $anggota);
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            ImageService::delete($anggota->foto);
            $data['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        $anggota->update($data);

        return redirect()->route('admin.units.members.index', $unit)
            ->with('success', 'Data anggota lembaga berhasil diperbarui.');
    }

    public function destroy(UnitDesa $unit, AnggotaUnitDesa $anggota): RedirectResponse
    {
        $anggota = $this->memberForUnit($unit, $anggota);
        ImageService::delete($anggota->foto);
        $anggota->delete();

        return redirect()->route('admin.units.members.index', $unit)
            ->with('success', 'Anggota lembaga berhasil dihapus.');
    }

    private function memberForUnit(UnitDesa $unit, AnggotaUnitDesa $anggota): AnggotaUnitDesa
    {
        abort_unless($anggota->unit_desa_id === $unit->id, 404);

        return $anggota;
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'urutan' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:Aktif,Draft,Arsip'],
        ]);
    }
}
