<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Setting;
use App\Models\UnitDesa;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $appSettings = Setting::first();
        $search = $request->get('search', '');
        $status = $request->get('status', '');

        $agendas = Agenda::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($innerQuery) use ($search) {
                    $innerQuery->where('judul', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhere('penyelenggara', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('admin.agenda', compact('appSettings', 'agendas', 'search', 'status'));
    }

    public function create(): View
    {
        $appSettings = Setting::first();
        $units = UnitDesa::orderBy('urutan')->orderBy('nama')->get();

        return view('admin.agenda-form', compact('appSettings', 'units'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['penyelenggara'] = $this->resolveOrganizer($request);
        unset($data['penyelenggara_type'], $data['penyelenggara_select'], $data['penyelenggara_custom']);

        if ($request->hasFile('foto')) {
            $data['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        Agenda::create($data);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda): View
    {
        $appSettings = Setting::first();
        $units = UnitDesa::orderBy('urutan')->orderBy('nama')->get();

        return view('admin.agenda-form', compact('appSettings', 'agenda', 'units'));
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['penyelenggara'] = $this->resolveOrganizer($request);
        unset($data['penyelenggara_type'], $data['penyelenggara_select'], $data['penyelenggara_custom']);

        if ($request->hasFile('foto')) {
            ImageService::delete($agenda->foto);
            $data['foto'] = ImageService::convertAndSave($request->file('foto'));
        }

        $agenda->update($data);

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        ImageService::delete($agenda->foto);
        $agenda->delete();

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }

    private function resolveOrganizer(Request $request): ?string
    {
        return $request->input('penyelenggara_type') === 'Lainnya'
            ? $request->input('penyelenggara_custom')
            : $request->input('penyelenggara_select');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'jam_mulai' => ['nullable', 'string', 'max:255'],
            'jam_selesai' => ['nullable', 'string', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'penyelenggara_type' => ['nullable', 'string', 'max:255'],
            'penyelenggara_select' => ['nullable', 'string', 'max:255'],
            'penyelenggara_custom' => ['nullable', 'string', 'max:255'],
            'peserta' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:Akan Datang,Berlangsung,Selesai,Dibatalkan'],
            'tampil_publik' => ['required', 'boolean'],
        ]);
    }
}
