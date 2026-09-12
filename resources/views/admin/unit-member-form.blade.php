@extends('layouts.admin')

@section('title', isset($anggota) ? 'Edit Anggota — Admin' : 'Tambah Anggota — Admin')
@section('active', 'units')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.units.members.index', $unit) }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
            Kembali ke Anggota
        </a>
        <strong>{{ isset($anggota) ? 'Edit Anggota' : 'Tambah Anggota' }}</strong>
    </header>
@endsection

@section('content')
    <div class="w-full card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
        <div class="kicker">{{ $unit->nama }}</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">
            {{ isset($anggota) ? 'Edit Data Anggota' : 'Tambah Anggota Baru' }}
        </h1>
        <p class="mt-1 text-sm mb-6" style="color:var(--muted)">Data anggota aktif akan otomatis tampil di halaman publik lembaga.</p>

        <form method="POST" action="{{ isset($anggota) ? route('admin.units.members.update', [$unit, $anggota]) : route('admin.units.members.store', $unit) }}" enctype="multipart/form-data">
            @csrf
            @if (isset($anggota))
                @method('PUT')
            @endif

            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
                <div class="form-field">
                    <label class="label" for="nama">Nama lengkap <span class="text-red-500">*</span></label>
                    <input id="nama" name="nama" class="input" value="{{ old('nama', $anggota->nama ?? '') }}" placeholder="Contoh: Siti Aminah" required>
                </div>
                <div class="form-field">
                    <label class="label" for="jabatan">Jabatan / Peran</label>
                    <input id="jabatan" name="jabatan" class="input" value="{{ old('jabatan', $anggota->jabatan ?? '') }}" placeholder="Contoh: Bendahara">
                </div>
                <div class="form-field full min-[641px]:col-span-2">
                    <label class="label" for="foto">Foto anggota</label>
                    <div class="flex items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50" style="border-color:var(--line)">
                        <div class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0">
                            <img id="member-preview" src="{{ isset($anggota) && $anggota->foto ? asset('images/' . $anggota->foto) : '' }}"
                                data-has-existing="{{ isset($anggota) && $anggota->foto ? 'true' : 'false' }}"
                                data-existing-src="{{ isset($anggota) && $anggota->foto ? asset('images/' . $anggota->foto) : '' }}"
                                class="preview-img w-full h-full object-contain bg-white {{ isset($anggota) && $anggota->foto ? '' : 'hidden' }}" alt="Preview foto anggota">
                            <span id="member-placeholder" class="px-2 text-center text-xs text-slate-400 {{ isset($anggota) && $anggota->foto ? 'hidden' : '' }}">Belum ada foto</span>
                        </div>
                        <div class="text-xs" style="color:var(--muted)">
                            <p class="font-bold" style="color:var(--ink)">Pratinjau foto anggota</p>
                            <p>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                        </div>
                    </div>
                    <input id="member-foto" name="foto" class="input" type="file" accept="image/*"
                        data-preview="#member-preview" data-placeholder="#member-placeholder" data-max-size="2097152">
                </div>
                <div class="form-field">
                    <label class="label" for="status">Status</label>
                    <select id="status" name="status" class="select" required>
                        @foreach (['Aktif', 'Draft', 'Arsip'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $anggota->status ?? 'Aktif') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label class="label" for="urutan">Urutan tampil</label>
                    <input id="urutan" name="urutan" class="input" type="number" min="0" value="{{ old('urutan', $anggota->urutan ?? 0) }}" required>
                </div>
            </div>

            <div class="actions flex items-center gap-3 mt-7">
                <a class="btn ghost" href="{{ route('admin.units.members.index', $unit) }}">Batal</a>
                <button class="btn flex items-center gap-2" type="submit">Simpan Anggota</button>
            </div>
        </form>
    </div>
@endsection
