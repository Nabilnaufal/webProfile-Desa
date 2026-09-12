@extends('layouts.admin')

@section('title', isset($agenda) ? 'Edit Agenda — Admin' : 'Tambah Agenda — Admin')
@section('active', 'agenda')

@section('topbar')
<header class="admin-topbar">
    <a href="{{ route('admin.agenda.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
        Kembali ke Agenda
    </a>
    <strong>{{ isset($agenda) ? 'Edit Agenda Kegiatan' : 'Tambah Agenda Baru' }}</strong>
</header>
@endsection

@section('content')
<div class="w-full card card-body p-[var(--panel-padding)] rounded-2xl bg-white border" style="border-color:var(--line)">
    <div class="kicker">Kegiatan Desa</div>
    <h1 class="text-2xl font-extrabold" style="color:var(--ink)">
        {{ isset($agenda) ? 'Edit Agenda Kegiatan' : 'Tambah Agenda Baru' }}
    </h1>
    <p class="mt-1 text-sm mb-6" style="color:var(--muted)">
        {{ isset($agenda) ? 'Perbarui rincian jadwal, tempat, dan informasi kegiatan desa.' : 'Isi rincian jadwal, lokasi, dan detail acara kegiatan desa yang akan dilaksanakan.' }}
    </p>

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

    <form method="POST" action="{{ isset($agenda) ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}" enctype="multipart/form-data">
        @csrf
        @if (isset($agenda))
            @method('PUT')
        @endif

        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-4">

            <!-- Judul Agenda -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label">Judul Agenda / Kegiatan <span class="text-red-500">*</span></label>
                <input class="input" name="judul" placeholder="Contoh: Rapat Koordinasi Pengurus BUMDes Kuartal III" value="{{ old('judul', $agenda->judul ?? '') }}" required>
            </div>

            <!-- Tanggal Mulai -->
            <div class="form-field">
                <label class="label">Tanggal Mulai</label>
                <input class="input" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($agenda->tanggal_mulai) ? $agenda->tanggal_mulai->format('Y-m-d') : '') }}">
            </div>

            <!-- Tanggal Selesai -->
            <div class="form-field">
                <label class="label">Tanggal Selesai</label>
                <input class="input" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($agenda->tanggal_selesai) ? $agenda->tanggal_selesai->format('Y-m-d') : '') }}">
            </div>

            <!-- Jam Mulai -->
            <div class="form-field">
                <label class="label">Jam Mulai</label>
                <input class="input" type="text" name="jam_mulai" placeholder="Contoh: 08:00 WIB" value="{{ old('jam_mulai', $agenda->jam_mulai ?? '08:00 WIB') }}">
            </div>

            <!-- Jam Selesai -->
            <div class="form-field">
                <label class="label">Jam Selesai</label>
                <input class="input" type="text" name="jam_selesai" placeholder="Contoh: 12:00 WIB" value="{{ old('jam_selesai', $agenda->jam_selesai ?? '12:00 WIB') }}">
            </div>

            <!-- Lokasi Kegiatan -->
            <div class="form-field">
                <label class="label">Lokasi Kegiatan</label>
                <input class="input" name="lokasi" placeholder="Contoh: Balai {{ $appSettings->nama_desa ?? 'Desa Marindal 2' }} / Gedung BUMDes Lt. 2" value="{{ old('lokasi', $agenda->lokasi ?? '') }}">
            </div>

            <!-- Kategori -->
            <div class="form-field">
                <label class="label">Kategori Kegiatan</label>
                <select class="select" name="kategori">
                    <option value="">Pilih Kategori</option>
                    @foreach (['Rapat', 'Pelatihan', 'Panen', 'Musyawarah', 'Pameran / Bazaar', 'Kesehatan', 'Sosial', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" @selected(old('kategori', $agenda->kategori ?? '') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Penyelenggara (Dynamic Select / Manual Input) -->
            <div class="form-field min-[641px]:col-span-2 bg-slate-50/70 p-4 rounded-2xl border" style="border-color:var(--line)">
                <label class="label mb-2">Penyelenggara / Unit Desa</label>
                @php
                    $unitNames = isset($units) ? $units->pluck('nama')->toArray() : [];
                    $val = old('penyelenggara_select', $agenda->penyelenggara ?? '');
                    $isCustom = false;
                    if (old('penyelenggara_type') === 'Lainnya') {
                        $isCustom = true;
                    } elseif (!empty($val) && !in_array($val, $unitNames)) {
                        $isCustom = true;
                    }
                @endphp

                <div class="grid grid-cols-1 min-[641px]:grid-cols-2 gap-3">
                    <div>
                        <select id="penyelenggara_type" name="penyelenggara_type" class="select" onchange="togglePenyelenggaraInput(this.value)">
                            <option value="Select" {{ !$isCustom ? 'selected' : '' }}>Pilih dari Unit Desa</option>
                            <option value="Lainnya" {{ $isCustom ? 'selected' : '' }}>Lainnya (Ketik Manual...)</option>
                        </select>
                    </div>

                    <div id="penyelenggara_select_box" class="{{ $isCustom ? 'hidden' : '' }}">
                        <select name="penyelenggara_select" class="select">
                            <option value="">-- Pilih Unit Desa --</option>
                            @foreach ($units as $u)
                                <option value="{{ $u->nama }}" @selected(!$isCustom && $val === $u->nama)>{{ $u->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div id="penyelenggara_custom_box" class="{{ !$isCustom ? 'hidden' : '' }}">
                        <input name="penyelenggara_custom" class="input" placeholder="Masukkan nama penyelenggara lainnya..."
                               value="{{ old('penyelenggara_custom', $isCustom ? ($agenda->penyelenggara ?? '') : '') }}">
                    </div>
                </div>
            </div>

            <!-- Sasaran Peserta -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label">Sasaran Peserta</label>
                <input class="input" name="peserta" placeholder="Contoh: Pengurus BUMDes, Ibu PKK, Warga Umum..." value="{{ old('peserta', $agenda->peserta ?? '') }}">
            </div>

            <!-- Foto Agenda dengan Pratinjau Langsung -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label">Foto / Banner Agenda</label>
                <div class="flex items-center gap-4 mb-3 p-3 rounded-2xl border bg-slate-50/50" style="border-color:var(--line)">
                    <div class="w-20 h-20 rounded-xl overflow-hidden border bg-white flex items-center justify-center shrink-0">
                        <img id="agenda-preview" src="{{ isset($agenda) && $agenda->foto ? asset('images/' . $agenda->foto) : '' }}"
                            data-has-existing="{{ isset($agenda) && $agenda->foto ? 'true' : 'false' }}"
                            data-existing-src="{{ isset($agenda) && $agenda->foto ? asset('images/' . $agenda->foto) : '' }}"
                            class="preview-img w-full h-full object-contain bg-white {{ isset($agenda) && $agenda->foto ? '' : 'hidden' }}">
                        <span id="agenda-placeholder" class="px-2 text-center text-xs text-slate-400 {{ isset($agenda) && $agenda->foto ? 'hidden' : '' }}">Belum ada banner</span>
                    </div>
                    <div class="text-xs text-[var(--muted)]">
                        <p class="font-bold text-[var(--ink)] mb-1">Pratinjau Banner Agenda</p>
                        <p>Unggah foto banner agenda kegiatan (Format: JPG, PNG, WEBP — Max 2MB).</p>
                    </div>
                </div>
                <input id="agenda-foto" class="input" type="file" name="foto" accept="image/*"
                    data-preview="#agenda-preview" data-placeholder="#agenda-placeholder" data-max-size="2097152">
            </div>

            <!-- Deskripsi Kegiatan -->
            <div class="form-field min-[641px]:col-span-2">
                <label class="label">Deskripsi Kegiatan</label>
                <textarea class="textarea" name="deskripsi" rows="4" placeholder="Tuliskan latar belakang, tujuan, dan informasi lengkap tentang kegiatan ini...">{{ old('deskripsi', $agenda->deskripsi ?? '') }}</textarea>
            </div>

            <!-- Status -->
            <div class="form-field">
                <label class="label">Status Agenda</label>
                <select class="select" name="status" required>
                    @foreach (['Akan Datang', 'Berlangsung', 'Selesai', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $agenda->status ?? 'Akan Datang') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tampil di Publik -->
            <div class="form-field">
                <label class="label">Tampil di Halaman Publik</label>
                <select class="select" name="tampil_publik" required>
                    <option value="1" @selected(old('tampil_publik', $agenda->tampil_publik ?? true))>Ya — Tampilkan</option>
                    <option value="0" @selected(!old('tampil_publik', $agenda->tampil_publik ?? true))>Tidak — Sembunyikan</option>
                </select>
            </div>

        </div>

        <div class="actions flex items-center gap-3 mt-7">
            <a class="btn ghost flex items-center gap-1.5" href="{{ route('admin.agenda.index') }}">
                Batal
            </a>
            <button class="btn flex items-center gap-2" type="submit">
                <span>{{ isset($agenda) ? 'Perbarui Agenda' : 'Simpan Agenda' }}</span>
            </button>
        </div>
    </form>
</div>

<script>
function togglePenyelenggaraInput(type) {
    const selectBox = document.getElementById('penyelenggara_select_box');
    const customBox = document.getElementById('penyelenggara_custom_box');
    if (type === 'Lainnya') {
        selectBox.classList.add('hidden');
        customBox.classList.remove('hidden');
    } else {
        selectBox.classList.remove('hidden');
        customBox.classList.add('hidden');
    }
}
</script>
@endsection
