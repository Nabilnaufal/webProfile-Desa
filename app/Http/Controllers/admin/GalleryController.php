<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $data = gallery::all();

        return view('admin.gallery', compact('data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required',
            'tanggal_kegiatan' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'caption' => 'required',

        ]);

        // handle upload ke public
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['foto'] = $filename;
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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'caption' => 'required',
        ]);

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if ($gallery->foto && file_exists(public_path('images/'.$gallery->foto))) {
                unlink(public_path('images/'.$gallery->foto));
            }

            // Upload foto baru
            $file = $request->file('foto');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['foto'] = $filename;
        }

        $gallery->update($validated);

        return redirect()
            ->route('admin.gallery')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(gallery $gallery)
    {

        $gallery->delete();

        return redirect()->route('admin.gallery')
            ->with('success', 'Foto berhasil Dihapus!');
    }
}
