<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\news;
use App\Services\ImageService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $data = news::query();
        $data = $data->paginate(10)->withQueryString();

        return view('admin.news', compact('data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_publikasi' => 'required',
            'penulis' => 'required|string|max:255',
            'ringkasan' => 'required|string|max:255',
            'isi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        // handle upload & konversi ke webp
        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        news::create($validated);

        return redirect()
            ->route('admin.news')
            ->with('success', 'Berita Telah Berhasil Ditambah!');
    }

    public function edit(news $news)
    {
        return view('admin.news-form', compact('news'));
    }

    public function update(Request $request, news $news)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_publikasi' => 'required',
            'penulis' => 'required|string|max:255',
            'ringkasan' => 'required|string|max:255',
            'isi' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = ImageService::convertAndSave($request->file('foto'), $news->foto);
        }

        $news->update($validated);

        return redirect()
            ->route('admin.news')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(news $news)
    {
        ImageService::delete($news->foto);
        $news->delete();

        return redirect()->route('admin.news')
            ->with('success', 'Berita berhasil Dihapus!');
    }
}
