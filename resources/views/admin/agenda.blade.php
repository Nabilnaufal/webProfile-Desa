@extends('layouts.admin')

@section('title', 'Agenda — Admin')
@section('active', 'agenda')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
            <i class="fa-solid fa-arrow-left"></i> Dashboard
        </a>
        <strong><i class="fa-solid fa-calendar-days me-1"></i> Agenda & Kegiatan</strong>
    </header>
@endsection

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <div class="kicker">Kegiatan Desa</div>
            <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Agenda & Jadwal Kegiatan</h1>
            <p class="text-sm mt-1" style="color:var(--muted)">Kelola jadwal rapat, pelatihan, panen, dan acara BUMDes / unit
                desa lainnya.</p>
        </div>
        <a class="btn flex items-center gap-2 shrink-0" href="{{ route('admin.agenda.create') }}">
            <i class="fa-solid fa-plus"></i> Tambah Agenda
        </a>
    </div>

    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ route('admin.agenda.index') }}" class="mb-5 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[200px]">
            <i
                class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none"></i>
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari judul, lokasi, atau penyelenggara..." class="input !pl-9 w-full" autocomplete="off">
        </div>
        <select name="status" class="select !w-auto min-w-[140px]">
            <option value="">Semua Status</option>
            @foreach (['Akan Datang', 'Berlangsung', 'Selesai', 'Dibatalkan'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button class="btn flex items-center gap-1.5" type="submit"><i class="fa-solid fa-filter"></i> Terapkan</button>
        @if ($search || $status)
            <a href="{{ route('admin.agenda.index') }}" class="btn ghost flex items-center gap-1.5"><i
                    class="fa-solid fa-xmark"></i> Reset</a>
        @endif
    </form>

    @if ($agendas->isEmpty())
        <div class="card p-8 text-center text-[var(--muted)] rounded-2xl bg-white border" style="border-color:var(--line)">
            <div
                class="w-12 h-12 rounded-full bg-emerald-100 text-[var(--primary)] flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            @if ($search || $status)
                <p class="font-bold text-sm text-[var(--ink)]">Tidak Ditemukan</p>
                <p class="text-xs mt-1 mb-4" style="color:var(--muted)">Tidak ada agenda yang cocok dengan pencarian
                    tersebut.</p>
                <a href="{{ route('admin.agenda.index') }}" class="btn ghost text-xs inline-flex items-center gap-1.5"><i
                        class="fa-solid fa-xmark"></i> Reset Pencarian</a>
            @else
                <p class="font-bold text-sm text-[var(--ink)]">Belum Ada Agenda Kegiatan</p>
                <p class="text-xs mt-1 mb-4" style="color:var(--muted)">Klik tombol di bawah untuk menambahkan agenda
                    kegiatan desa baru.</p>
                <a href="{{ route('admin.agenda.create') }}" class="btn ghost text-xs inline-flex items-center gap-1.5"><i
                        class="fa-solid fa-plus"></i> Tambah Agenda Pertama</a>
            @endif
        </div>
    @else
        @if ($search || $status)
            <p class="text-xs text-[var(--muted)] mb-4">
                Menampilkan <strong>{{ $agendas->count() }}</strong> hasil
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
            @foreach ($agendas as $ag)
                <article class="admin-record-card admin-agenda-card">
                    <div class="admin-record-media">
                            <img
                                src="{{ $ag->foto ? asset('images/' . $ag->foto) : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?q=80&w=800&auto=format&fit=crop' }}"
                                alt="{{ $ag->judul }}">
                            <div class="admin-record-shade" aria-hidden="true"></div>
                            <div class="admin-record-badges">
                            @if ($ag->kategori)
                                <span class="admin-record-badge">
                                    {{ $ag->kategori }}
                                </span>
                            @endif
                                <span class="admin-record-badge {{ $ag->status === 'Akan Datang' ? 'is-upcoming' : ($ag->status === 'Berlangsung' ? 'is-live' : ($ag->status === 'Selesai' ? 'is-done' : 'is-cancelled')) }}">
                                    {{ $ag->status }}
                                </span>
                            </div>
                            <div class="admin-record-actions" aria-label="Aksi {{ $ag->judul }}">
                                <a href="{{ route('admin.agenda.edit', $ag) }}" title="Edit agenda"
                                    aria-label="Edit {{ $ag->judul }}" class="admin-record-action edit">
                                    <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.agenda.destroy', $ag) }}"
                                    onsubmit="return confirm('Hapus agenda ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus agenda" aria-label="Hapus {{ $ag->judul }}"
                                        class="admin-record-action delete">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="admin-record-caption">
                                <p>Agenda Kegiatan</p>
                                <h3>{{ $ag->judul }}</h3>
                            </div>
                    </div>

                    <div class="admin-record-body">
                            @if ($ag->tanggal_mulai)
                                <p class="admin-record-date">
                                    <i class="fa-solid fa-calendar-day"></i>
                                    {{ $ag->tanggal_mulai->translatedFormat('d F Y') }} @if ($ag->jam_mulai)
                                        · {{ $ag->jam_mulai }}
                                    @endif
                                </p>
                            @endif
                            <p class="admin-record-description">
                                {{ $ag->deskripsi ?: 'Belum ada deskripsi kegiatan.' }}</p>

                            <div class="admin-record-tags">
                                @if ($ag->lokasi)
                                    <span>
                                        <i class="fa-solid fa-location-dot"></i> {{ $ag->lokasi }}
                                    </span>
                                @endif
                                @if ($ag->penyelenggara)
                                    <span>
                                        <i class="fa-solid fa-building"></i> {{ $ag->penyelenggara }}
                                    </span>
                                @endif
                            </div>
                    </div>
            @endforeach
            </div>
        </div>
    @endif
@endsection
