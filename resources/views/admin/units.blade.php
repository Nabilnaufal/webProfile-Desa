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
        <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[1024px]:grid-cols-3 gap-5">
            @foreach ($units as $unit)
                <div class="card overflow-hidden rounded-2xl border bg-white shadow-sm flex flex-col justify-between transition-all hover:shadow-md"
                    style="border-color:var(--line)">
                    <div>
                        <div class="media relative h-[180px] w-full overflow-hidden bg-emerald-900/10">
                            <img class="w-full h-full object-cover saturate-[.95] brightness-[.92]"
                                src="{{ $unit->foto ? asset('images/' . $unit->foto) : 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800&auto=format&fit=crop' }}"
                                alt="{{ $unit->nama }}">
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1">
                                @if ($unit->kategori)
                                    <span
                                        class="badge bg-slate-900/80 text-white backdrop-blur-md px-2.5 py-0.5 text-xs font-bold rounded-full border border-white/20">{{ $unit->kategori }}</span>
                                @endif
                                <span
                                    class="badge {{ $unit->status === 'Aktif' ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-white' }} px-2.5 py-0.5 text-xs font-bold rounded-full">
                                    {{ $unit->status }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-lg font-bold" style="color:var(--ink)">{{ $unit->nama }}</h3>
                                <span class="text-xs text-[var(--muted)] font-mono">#{{ $unit->urutan }}</span>
                            </div>
                            @if ($unit->penanggung_jawab)
                                <p class="text-xs font-semibold text-[var(--muted)] mt-1.5 flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-tie text-[var(--primary)]"></i>
                                    {{ $unit->penanggung_jawab }}
                                </p>
                            @endif
                            @if ($unit->kontak)
                                <p class="text-xs text-[var(--muted)] mt-1 flex items-center gap-1.5">
                                    <i class="fa-solid fa-address-book text-[var(--primary)]"></i> {{ $unit->kontak }}
                                </p>
                            @endif
                            <p class="text-sm text-[var(--muted)] mt-3 line-clamp-2 leading-relaxed">
                                {{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}</p>
                        </div>
                    </div>
                    <div class="card-footer p-4 flex flex-wrap items-center justify-between gap-2" style="border-color:var(--line)">
                        <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold"
                            href="{{ route('admin.units.edit', $unit) }}">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold"
                            href="{{ route('admin.units.members.index', $unit) }}">
                            <i class="fa-solid fa-users"></i> Anggota
                        </a>
                        <form method="POST" action="{{ route('admin.units.destroy', $unit) }}"
                            onsubmit="return confirm('Yakin ingin menghapus unit desa ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold"
                                style="background:#dc2626;color:#fff" type="submit">
                                <i class="fa-solid fa-trash-can"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
