@extends('layouts.admin')

@section('title', 'Anggota ' . $unit->nama . ' — Admin')
@section('active', 'units')

@section('topbar')
    <header class="admin-topbar">
        <a href="{{ route('admin.units.index') }}" class="flex items-center gap-1 text-sm font-bold text-[var(--primary)]">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Lembaga Desa
        </a>
        <strong><i class="fa-solid fa-users me-1"></i> Anggota Lembaga</strong>
    </header>
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-6 max-[640px]:block max-[640px]:mb-4">
        <div>
            <div class="kicker">{{ $unit->nama }}</div>
            <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Daftar Anggota</h1>
            <p class="mt-1 text-sm" style="color:var(--muted)">Kelola nama, jabatan, foto, dan urutan tampil anggota lembaga.</p>
        </div>
        <a class="btn flex items-center gap-2 shrink-0" href="{{ route('admin.units.members.create', $unit) }}">
            <i class="fa-solid fa-plus"></i> Tambah Anggota
        </a>
    </div>

    @if ($anggota->isEmpty())
        <div class="card p-8 text-center text-[var(--muted)] rounded-2xl bg-white border" style="border-color:var(--line)">
            <div class="w-12 h-12 rounded-full bg-emerald-100 text-[var(--primary)] flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
            <p class="font-bold text-sm text-[var(--ink)]">Belum Ada Anggota</p>
            <p class="text-xs mt-1 mb-4">Tambahkan anggota agar tampil pada halaman publik lembaga.</p>
            <a href="{{ route('admin.units.members.create', $unit) }}" class="btn ghost text-xs inline-flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i> Tambah Anggota Pertama
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[1024px]:grid-cols-3 gap-5">
            @foreach ($anggota as $item)
                <div class="card overflow-hidden rounded-2xl border bg-white shadow-sm flex flex-col justify-between" style="border-color:var(--line)">
                    <div class="p-5 flex items-center gap-4">
                        @if ($item->foto)
                            <img class="h-20 w-20 shrink-0 rounded-xl object-cover" src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->nama }}">
                        @else
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-[rgba(35,107,56,.1)] text-2xl text-(--primary)">
                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                            </div>
                        @endif
                        <div class="min-w-0">
                            <h3 class="text-lg!" style="color:var(--ink)">{{ $item->nama }}</h3>
                            <p class="text-sm mt-1" style="color:var(--muted)">{{ $item->jabatan ?: 'Anggota lembaga' }}</p>
                            <span class="inline-flex mt-2 rounded-full px-2 py-0.5 text-xs font-bold {{ $item->status === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->status }} · #{{ $item->urutan }}
                            </span>
                        </div>
                    </div>
                    <div class="card-footer p-4 flex items-center justify-between" style="border-color:var(--line)">
                        <a class="btn ghost !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" href="{{ route('admin.units.members.edit', [$unit, $item]) }}">
                            <i class="fa-solid fa-pen-to-square"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.units.members.destroy', [$unit, $item]) }}" onsubmit="return confirm('Yakin ingin menghapus anggota ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn !py-1.5 !px-3 !text-xs flex items-center gap-1.5 font-bold" style="background:#dc2626;color:#fff" type="submit">
                                <i class="fa-solid fa-trash-can"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
