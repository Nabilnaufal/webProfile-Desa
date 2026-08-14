<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Pemerintahan;
use Illuminate\Http\Request;

class PemerintahanController extends Controller
{
    public function index()
    {
        $kabinet = Pemerintahan::all();

        return view('admin.government', compact('kabinet'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'deskripsi_tugas' => 'required',

        ]);

        // handle upload ke public
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['foto'] = $filename;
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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
            'deskripsi_tugas' => 'required',
        ]);

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if ($pemerintahan->foto && file_exists(public_path('images/'.$pemerintahan->foto))) {
                unlink(public_path('images/'.$pemerintahan->foto));
            }

            // Upload foto baru
            $file = $request->file('foto');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $validated['foto'] = $filename;
        }

        $pemerintahan->update($validated);

        return redirect()
            ->route('admin.government.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Pemerintahan $pemerintahan)
    {
        $pemerintahan->delete();

        return redirect()->route('admin.government.index')
            ->with('success', 'data berhasil Dihapus!');
    }
}
