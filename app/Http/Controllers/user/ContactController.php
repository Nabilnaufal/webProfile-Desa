<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $data_desa = Setting::first();

        return view('contact', compact('data_desa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        Contact::create($validated);

        return redirect()->back()->with('success', 'Terima kasih, pesan Anda berhasil dikirim!');
    }
}

