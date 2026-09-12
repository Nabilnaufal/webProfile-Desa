@extends('layouts.public')

@section('title', 'Unit Desa - ' . ($appSettings->nama_desa ?? 'Desa Marindal 2'))
@section('active', 'units')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('home') }}">Home</a> / Unit Desa
</div>

<section class="page-hero" data-aos="fade-up">
    <div class="container">
        <div class="kicker">Kelembagaan warga</div>
        <h1>Unit {{ $appSettings->nama_desa ?? 'Desa Marindal 2' }}</h1>
        <p>Organisasi, komunitas, dan ruang kolaborasi yang menjaga desa tetap bergerak.</p>
    </div>
</section>

{{-- Search Bar --}}
<section class="py-6 max-[640px]:py-4">
    <div class="container">
        <form method="GET" action="{{ route('units.index') }}" class="flex flex-wrap items-center gap-3 max-[640px]:flex-col max-[640px]:items-stretch">
            <div class="relative flex-1 min-w-[220px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none z-10"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama unit, kategori, atau penanggung jawab..."
                       class="input !pl-10 w-full" autocomplete="off">
            </div>
            <button type="submit"
                    class="btn flex items-center gap-2 px-5 py-3 text-sm rounded-xl">
                <i class="fa-solid fa-magnifying-glass"></i> Cari
            </button>
            @if ($search)
                <a href="{{ route('units.index') }}"
                   class="btn ghost flex items-center gap-1.5 px-4 py-3 text-sm rounded-xl">
                    <i class="fa-solid fa-xmark"></i> Hapus
                </a>
            @endif
        </form>

        @if ($search)
            <p class="text-sm mt-3" style="color:var(--muted)">
                Hasil untuk "<strong style="color:var(--ink)">{{ $search }}</strong>" —
                <strong>{{ $units->count() }}</strong> unit ditemukan
            </p>
        @endif
    </div>
</section>

<section class="section py-6 max-[640px]:py-4">
    <div class="container grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3 gap-[22px] min-w-0 max-[640px]:gap-4">
        @forelse ($units as $unit)
            <a data-aos="fade-up" class="card unit-card overflow-hidden transition-transform duration-300 hover:-translate-y-1" href="{{ route('units.show', $unit) }}">
                <div class="media relative h-[210px] w-full overflow-hidden">
                    @if ($unit->foto)
                        <img class="w-full h-full object-cover saturate-[.95] brightness-[.88] transition-transform duration-500 hover:scale-105"
                            src="{{ asset('images/' . $unit->foto) }}" alt="{{ $unit->nama }}">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-[linear-gradient(135deg,#174b36,#236b38)] text-white/80">
                            <i class="fa-solid fa-building-columns text-5xl" aria-hidden="true"></i>
                        </div>
                    @endif
                    @if ($unit->kategori)
                        <span class="badge absolute left-4 top-4 bg-[rgba(8,24,18,0.78)] text-white backdrop-blur-md px-3 py-1 text-xs font-bold rounded-full border border-white/20">{{ $unit->kategori }}</span>
                    @endif
                </div>
                <div class="card-body p-[var(--panel-padding)] flex flex-col justify-between min-h-[190px]">
                    <div>
                        <h3 class="text-xl font-bold text-[var(--ink)]">{{ $unit->nama }}</h3>
                        @if ($unit->penanggung_jawab)
                            <p class="mt-1 text-xs font-semibold text-[var(--muted)]">Penanggung jawab: {{ $unit->penanggung_jawab }}</p>
                        @endif
                        <p class="mt-[10px] text-sm text-[var(--muted)] leading-relaxed">{{ $unit->deskripsi ?: 'Belum ada deskripsi unit desa.' }}</p>
                    </div>
                    <span class="btn ghost mt-4 inline-flex items-center text-[var(--primary)] font-bold text-sm">Lihat Detail -></span>
                </div>
            </a>
        @empty
            <div class="card p-8 text-center text-[var(--muted)] min-[641px]:col-span-2 min-[961px]:col-span-3">
                @if ($search)
                    <i class="fa-solid fa-magnifying-glass text-3xl mb-3 text-[var(--primary)] block"></i>
                    <p class="font-bold text-[var(--ink)]">Tidak ada unit desa yang cocok</p>
                    <p class="text-sm mt-1 mb-4">Coba kata kunci yang berbeda.</p>
                    <a href="{{ route('units.index') }}" class="btn ghost inline-flex items-center gap-1.5 text-sm px-4 py-2">
                        <i class="fa-solid fa-xmark"></i> Lihat Semua Unit Desa
                    </a>
                @else
                    Belum ada unit desa aktif.
                @endif
            </div>
        @endforelse
    </div>
</section>

<section class="section tight py-[66px] max-[640px]:py-[42px]">
    <div class="container">
        <div class="cta" data-aos="fade-up">
            <div class="kicker !text-[#d9ecff]">Potensi Warga</div>
            <h2>Eksplor UMKM {{ $appSettings->nama_desa ?? 'Desa Marindal 2' }}.</h2>
            <p class="mt-[14px]">Temukan usaha lokal, produk unggulan, dan karya warga yang tumbuh dari unit serta komunitas desa.</p>
            <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <a class="btn secondary" href="{{ route('contact') }}">Hubungi Desa</a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'simple'])
@endsection

@section('after_footer')
    <button class="scroll-top" data-scroll-top aria-label="Kembali ke atas">↑</button>
@endsection
