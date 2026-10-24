@extends('layouts.admin')

@section('title', 'Kelola Unit Desa — Admin ' . ($appSettings->nama_desa ?? 'Desa Marindal 2'))
@section('active', 'units')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
            <i class="fa-solid fa-arrow-left"></i> Dashboard
        </a>
        <strong><i class="fa-solid fa-building-flag me-1"></i> Kelola Unit Desa</strong>
    </header>
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-6 max-[640px]:block max-[640px]:mb-4">
        <div>
            <div class="kicker">Kelembagaan</div>
            <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Unit {{ $appSettings->nama_desa ?? 'Desa Marindal 2' }}
            </h1>
            <p class="mt-1 text-sm" style="color:var(--muted)">Kelola daftar lembaga, penanggung jawab, dan program kerja
                unit desa.</p>
        </div>
        <a class="btn flex items-center gap-2 shrink-0" href="{{ route('admin.units.create') }}">
            <i class="fa-solid fa-plus"></i> Tambah Unit Desa
        </a>
    </div>

    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ route('admin.units.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[200px]">
            <i
                class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none"></i>
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari nama, kategori, atau penanggung jawab..." class="input !pl-9 w-full" autocomplete="off">
        </div>
        <select name="status" class="select !w-auto min-w-[130px]">
            <option value="">Semua Status</option>
            @foreach (['Aktif', 'Draft', 'Arsip'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button class="btn flex items-center gap-1.5" type="submit"><i class="fa-solid fa-filter"></i> Terapkan</button>
        @if ($search || $status)
            <a href="{{ route('admin.units.index') }}" class="btn ghost flex items-center gap-1.5"><i
                    class="fa-solid fa-xmark"></i> Reset</a>
        @endif
    </form>

    @if ($units->isEmpty())
        <div class="card p-8 text-center text-[var(--muted)] rounded-2xl bg-white border" style="border-color:var(--line)">
            <div
                class="w-12 h-12 rounded-full bg-emerald-100 text-[var(--primary)] flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-building-circle-exclamation"></i>
            </div>
            @if ($search || $status)
                <p class="font-bold text-sm text-[var(--ink)]">Tidak Ditemukan</p>
                <p class="text-xs mt-1 mb-4" style="color:var(--muted)">Tidak ada unit desa yang cocok dengan pencarian
                    tersebut.</p>
                <a href="{{ route('admin.units.index') }}" class="btn ghost text-xs inline-flex items-center gap-1.5"><i
                        class="fa-solid fa-xmark"></i> Reset Pencarian</a>
            @else
                <p class="font-bold text-sm text-[var(--ink)]">Belum Ada Unit Desa</p>
                <p class="text-xs mt-1 mb-4" style="color:var(--muted)">Klik tombol di bawah untuk menambahkan unit desa
                    pertama.</p>
                <a href="{{ route('admin.units.create') }}" class="btn ghost text-xs inline-flex items-center gap-1.5"><i
                        class="fa-solid fa-plus"></i> Tambah Unit Desa</a>
            @endif
        </div>
    @else
        @if ($search || $status)
            <p class="text-xs text-[var(--muted)] mb-4">
                Menampilkan <strong>{{ $units->count() }}</strong> hasil
                @if ($search)
                    untuk "<strong>{{ $search }}</strong>"
                @endif
                @if ($status)
                    · Status: <strong>{{ $status }}</strong>
                @endif
            </p>
        @endif
        <div class="card admin-record-panel">
            <div class="admin-record-grid">
            @foreach ($units as $unit)
                <article class="admin-record-card admin-unit-card">
                    <div class="admin-record-media">
                            <img
                                src="{{ $unit->foto ? asset('images/' . $unit->foto) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop' }}"
                                alt="{{ $unit->nama }}">
                            <div class="admin-record-shade" aria-hidden="true"></div>
                            <div class="admin-record-badges">
                                @if ($unit->kategori)
                                    <span class="admin-record-badge">{{ $unit->kategori }}</span>
                                @endif
                                <span class="admin-record-badge {{ $unit->status === 'Aktif' ? 'is-active' : 'is-muted' }}">
                                    {{ $unit->status }}
                                </span>
                            </div>
                            <div class="admin-record-actions" aria-label="Aksi {{ $unit->nama }}">
                                <a href="{{ route('admin.units.edit', $unit) }}" title="Edit unit"
                                    aria-label="Edit {{ $unit->nama }}" class="admin-record-action edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('admin.units.members.index', $unit) }}" title="Kelola anggota"
                                    aria-label="Kelola anggota {{ $unit->nama }}" class="admin-record-action members">
                                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.units.destroy', $unit) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus unit desa ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus unit" aria-label="Hapus {{ $unit->nama }}"
                                        class="admin-record-action delete">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="admin-record-caption">
                                <p>Unit Desa <span>#{{ $unit->urutan }}</span></p>
                                <h3>{{ $unit->nama }}</h3>
                            </div>
                    </div>
                    <div class="admin-record-body">
                        @if ($unit->penanggung_jawab)
                            <p class="admin-record-meta">
                                <i class="fa-solid fa-user-tie"></i>
                                <span>{{ $unit->penanggung_jawab }}</span>
                            </p>
                        @endif
                        @if ($unit->kontak)
                            <p class="admin-record-meta">
                                <i class="fa-solid fa-address-book"></i>
                                <span>{{ $unit->kontak }}</span>
                            </p>
                        @endif
                        <p class="admin-record-description">
                            {{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}
                        </p>
                    </div>
                </article>
            @endforeach
            </div>
        </div>
    @endif
@endsection
