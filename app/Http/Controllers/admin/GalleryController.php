<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\gallery;
use App\Services\ImageService;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $data = gallery::query();
        $data = $data->paginate(10)->withQueryString();

        return view('admin.gallery', compact('data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required',
            'tanggal_kegiatan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        // Caption sudah tidak digunakan pada kartu galeri publik.
        $validated['caption'] = '';

        // handle upload & konversi ke webp
        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        gallery::create($validated);

        return redirect()
            ->route('admin.gallery')
            ->with('success', 'Gallery Telah Berhasil Ditambah!');
    }

    public function edit(gallery $gallery)
    {
        return view('admin.gallery-form', compact('gallery'));
    }

    public function update(Request $request, gallery $gallery)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required',
            'tanggal_kegiatan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $validated['caption'] = $gallery->caption ?? '';

        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageService::convertAndSave($request->file('foto'), $gallery->foto);
        }

        $gallery->update($validated);

        return redirect()
            ->route('admin.gallery')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(gallery $gallery)
    {
        ImageService::delete($gallery->foto);
        $gallery->delete();

        return redirect()->route('admin.gallery')
            ->with('success', 'Foto berhasil Dihapus!');
    }
}
