<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $setting->update([
            'nama_desa' => $request->nama_desa,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('succes', 'Data desa telah Berhasil di perbarui.');
    }
}
