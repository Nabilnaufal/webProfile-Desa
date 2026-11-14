@extends('layouts.admin')

@section('title', isset($unit) ? 'Edit Unit Desa — Admin' : 'Tambah Unit Desa — Admin')
@section('active', 'units')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.units.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
            Kembali ke Unit Desa
        </a>
        <strong>{{ isset($unit) ? 'Edit Unit Desa' : 'Tambah Unit Desa Baru' }}</strong>
    </header>
@endsection

@section('content')
    <div class="w-full card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
        <div class="kicker">Kelembagaan</div>
        <h1 class="text-2xl font-extrabold" style="color:var(--ink)">
            {{ isset($unit) ? 'Edit Profil Unit Desa' : 'Tambah Unit Desa Baru' }}</h1>
        <p class="mt-1 text-sm mb-6" style="color:var(--muted)">Lengkapi rincian penanggung jawab, program kerja, dan profil
            unit desa.</p>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <strong class="font-bold">Terjadi kesalahan input:</strong>
                <ul class="mt-1 list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ isset($unit) ? route('admin.units.update', $unit) : route('admin.units.store') }}"
            enctype="multipart/form-data">
            @csrf
            @if (isset($unit))
                @method('PUT')
            @endif

            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">
                <div class="form-field">
                    <label class="label" for="nama">Nama Unit Desa <span class="text-red-500">*</span></label>
                    <input id="nama" name="nama" class="input"
                        placeholder="Contoh: BUMDes {{ $appSettings->nama_desa ?? 'Marindal 2' }}"
                        value="{{ old('nama', $unit->nama ?? '') }}" required>
                </div>

                <div class="form-field">
                    <label class="label" for="penanggung_jawab">Ketua / Penanggung Jawab</label>
                    <input id="penanggung_jawab" name="penanggung_jawab" class="input" placeholder="Contoh: Rizal Hidayat"
                        value="{{ old('penanggung_jawab', $unit->penanggung_jawab ?? '') }}">
                </div>

                <div class="form-field">
                    <label class="label" for="kategori">Kategori Unit</label>
                    <select id="kategori" name="kategori" class="select">
                        <option value="">Pilih Kategori</option>
                        @foreach (['Ekonomi', 'Sosial & Keluarga', 'Kepemudaan', 'Kesehatan', 'Pertanian', 'Keuangan Warga'] as $kategori)
                            <option value="{{ $kategori }}" @selected(old('kategori', $unit->kategori ?? '') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label class="label" for="kontak">Nomor Kontak / Email Unit</label>
                    <input id="kontak" name="kontak" class="input" placeholder="Contoh: 0812-3456-7890 / email@desa.id"
                        value="{{ old('kontak', $unit->kontak ?? '') }}">
                </div>

                <!-- Foto Sampul Unit Desa dengan Pratinjau Langsung -->
                <div class="form-field full min-[641px]:col-span-2">
                    <label class="label" for="foto">Foto Sampul Unit Desa</label>
                    <div class="flex items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50"
                        style="border-color:var(--line)">
                        <div
                            class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0">
                            <img id="unit-preview"
                                src="{{ isset($unit) && $unit->foto ? asset('images/' . $unit->foto) : '' }}"
                                data-has-existing="{{ isset($unit) && $unit->foto ? 'true' : 'false' }}"
                                data-existing-src="{{ isset($unit) && $unit->foto ? asset('images/' . $unit->foto) : '' }}"
                                class="preview-img w-full h-full object-contain bg-white {{ isset($unit) && $unit->foto ? '' : 'hidden' }}">
                            <span id="unit-placeholder"
                                class="px-2 text-center text-xs text-slate-400 {{ isset($unit) && $unit->foto ? 'hidden' : '' }}">Belum
                                ada foto</span>
                        </div>
                        <div class="text-xs text-[var(--muted)]">
                            <p class="font-bold text-[var(--ink)] mb-1">Pratinjau Foto Sampul Unit</p>
                            <p>Format JPG, PNG, atau WEBP. Maksimal 2MB.</p>
                        </div>
                    </div>
                    <input id="foto" name="foto" class="input" type="file" accept="image/*"
                        data-preview="#unit-preview" data-placeholder="#unit-placeholder" data-max-size="2097152">
                </div>

                <div class="form-field full min-[641px]:col-span-2">
                    <label class="label" for="deskripsi">Deskripsi Singkat Unit</label>
                    <textarea id="deskripsi" name="deskripsi" class="textarea" rows="4"
                        placeholder="Ceritakan peran, visi, dan kegiatan utama unit desa...">{{ old('deskripsi', $unit->deskripsi ?? '') }}</textarea>
                </div>

                <div class="form-field full min-[641px]:col-span-2">
                    <label class="label" for="program_kerja">Program Kerja Utama</label>
                    <textarea id="program_kerja" name="program_kerja" class="textarea" rows="4"
                        placeholder="Tuliskan daftar program kerja unggulan, pisahkan per baris...">{{ old('program_kerja', $unit->program_kerja ?? '') }}</textarea>
                </div>

                <div class="form-field">
                    <label class="label" for="status">Status Keaktifan</label>
                    <select id="status" name="status" class="select" required>
                        @foreach (['Aktif', 'Draft', 'Arsip'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $unit->status ?? 'Aktif') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-field">
                    <label class="label" for="urutan">Urutan Tampil</label>
                    <input id="urutan" name="urutan" class="input" type="number" min="0"
                        value="{{ old('urutan', $unit->urutan ?? 0) }}" required>
                </div>
            </div>

            <div class="actions flex items-center gap-3 mt-7">
                <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.units.index') }}">
                    Batal
                </a>
                @if (isset($unit))
                    <a class="btn ghost flex items-center gap-1.5"
                        href="{{ route('admin.units.members.index', $unit) }}">
                        Kelola Anggota
                    </a>
                @endif
                <button class="btn flex items-center gap-2" type="submit">
                    <span>{{ isset($unit) ? 'Perbarui Unit Desa' : 'Simpan Unit Desa' }}</span>
                </button>
            </div>
        </form>
    </div>
@endsection
