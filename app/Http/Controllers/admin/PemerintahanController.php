<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Pemerintahan;
use App\Services\ImageService;
use Illuminate\Http\Request;

class PemerintahanController extends Controller
{
    public function index()
    {
        $kabinet = Pemerintahan::getSorted();

        return view('admin.government', compact('kabinet'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'deskripsi_tugas' => 'required',
        ]);

        // handle upload & konversi ke webp
        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        Pemerintahan::create($validated);

        return redirect()
            ->route('admin.government.index')
            ->with('success', 'Data Kabinet Telah Berhasil Ditambah!');
    }

    public function edit(Pemerintahan $pemerintahan)
    {
        return view('admin.government-form', compact('pemerintahan'));
    }

    public function update(Request $request, Pemerintahan $pemerintahan)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'deskripsi_tugas' => 'required',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageService::convertAndSave($request->file('foto'), $pemerintahan->foto);
        }

        $pemerintahan->update($validated);

        return redirect()
            ->route('admin.government.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Pemerintahan $pemerintahan)
    {
        ImageService::delete($pemerintahan->foto);
        $pemerintahan->delete();

        return redirect()->route('admin.government.index')
            ->with('success', 'data berhasil Dihapus!');
    }
}
