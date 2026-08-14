<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\news;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $data = news::all();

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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',

        ]);

        // handle upload ke public
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['foto'] = $filename;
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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if ($news->foto && file_exists(public_path('images/'.$news->foto))) {
                unlink(public_path('images/'.$news->foto));
            }

            // Upload foto baru
            $file = $request->file('foto');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['foto'] = $filename;
        }

        $news->update($validated);

        return redirect()
            ->route('admin.news')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(news $news)
    {
        $news->delete();

        return redirect()->route('admin.news')
            ->with('success', 'Berita berhasil Dihapus!');
    }
}
