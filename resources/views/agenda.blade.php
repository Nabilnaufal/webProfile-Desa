@extends('layouts.public')

@section('title', 'Agenda Kegiatan — ' . ($appSettings->nama_desa ?? 'Desa Marindal 2'))
@section('active', 'agenda')

@section('content')
<div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
    <a href="{{ route('home') }}">Home</a> / Agenda
</div>

<section class="page-hero" data-aos="fade-up">
    <div class="container">
        <div class="kicker">Jadwal & Kegiatan</div>
        <h1>Agenda {{ $appSettings->nama_desa ?? 'Desa Marindal 2' }}</h1>
        <p>Rapat, pelatihan, panen, dan berbagai kegiatan BUMDes dan unit desa lainnya yang bisa diikuti warga.</p>
    </div>
</section>

{{-- Search & Filter Bar --}}
<section class="py-6 max-[640px]:py-4">
    <div class="container">
        <form method="GET" action="{{ route('agenda.index') }}" class="flex flex-wrap items-center gap-3 max-[640px]:flex-col max-[640px]:items-stretch">
            <div class="relative flex-1 min-w-[220px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-[var(--muted)] text-sm pointer-events-none z-10"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari agenda, lokasi, atau penyelenggara..."
                       class="input !pl-10 w-full" autocomplete="off">
            </div>
            @if ($kategoriList->isNotEmpty())
                <select name="kategori" class="select !w-auto min-w-[150px]">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            @endif
            <button type="submit" class="btn flex items-center gap-2 px-5 py-3 text-sm rounded-xl">
                <i class="fa-solid fa-magnifying-glass"></i> Cari
            </button>
            @if ($search || $kategori)
                <a href="{{ route('agenda.index') }}" class="btn ghost flex items-center gap-1.5 px-4 py-3 text-sm rounded-xl">
                    <i class="fa-solid fa-xmark"></i> Hapus
                </a>
            @endif
        </form>

        @if ($search || $kategori)
            <p class="text-sm mt-3" style="color:var(--muted)">
                Menampilkan <strong>{{ $agendas->count() }}</strong> agenda
                @if ($search) untuk "<strong style="color:var(--ink)">{{ $search }}</strong>"@endif
                @if ($kategori) · Kategori: <strong style="color:var(--ink)">{{ $kategori }}</strong>@endif
            </p>
        @endif
    </div>
</section>

<section class="section py-6 max-[640px]:py-4">
    <div class="container">
        @if ($agendas->isEmpty())
            <div class="card p-8 text-center text-[var(--muted)] rounded-2xl bg-white border" style="border-color:var(--line)">
                <i class="fa-solid fa-calendar-xmark text-3xl mb-2 text-[var(--primary)]"></i>
                @if ($search || $kategori)
                    <p class="font-bold text-sm text-[var(--ink)]">Tidak ada agenda yang cocok</p>
                    <p class="text-xs mt-1 mb-4">Coba kata kunci atau kategori yang berbeda.</p>
                    <a href="{{ route('agenda.index') }}" class="btn ghost inline-flex items-center gap-1.5 text-sm px-4 py-2">
                        <i class="fa-solid fa-xmark"></i> Lihat Semua Agenda
                    </a>
                @else
                    <p class="font-bold text-sm text-[var(--ink)]">Belum Ada Agenda Publik</p>
                    <p class="text-xs mt-1" style="color:var(--muted)">Agenda kegiatan desa terbaru akan ditampilkan di halaman ini.</p>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-3 gap-6">
                @foreach($agendas as $i => $ag)
                    <div data-aos="fade-up" data-aos-delay="{{ $i * 100 }}"
                       class="rounded-2xl overflow-hidden flex flex-col border transition-transform duration-300 hover:-translate-y-1 bg-white"
                       style="border-color:var(--line);box-shadow:0 2px 12px rgba(0,0,0,.06)">

                        {{-- Media --}}
                        <div class="relative h-[200px] overflow-hidden bg-slate-900/10">
                            <img class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                 style="filter:saturate(.92) brightness(.82)"
                                 src="{{ $ag->foto ? asset('images/' . $ag->foto) : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?q=80&w=800&auto=format&fit=crop' }}"
                                 alt="{{ $ag->judul }}">

                            @if ($ag->kategori)
                                <span class="absolute text-white text-xs font-bold rounded-full px-2.5 py-1"
                                      style="top:10px;left:10px;background:rgba(8,24,18,.82);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.2)">
                                    {{ $ag->kategori }}
                                </span>
                            @endif

                            <span class="absolute text-white text-xs font-bold rounded-full px-2.5 py-1
                                {{ $ag->status === 'Akan Datang' ? 'bg-emerald-600' : ($ag->status === 'Berlangsung' ? 'bg-blue-600' : ($ag->status === 'Selesai' ? 'bg-slate-600' : 'bg-rose-600')) }}"
                                style="top:10px;right:10px">
                                {{ $ag->status }}
                            </span>
                        </div>

                        {{-- Body --}}
                        <div class="p-5 flex flex-col flex-1 justify-between">
                            <div>
                                @if ($ag->tanggal_mulai)
                                    <p class="text-xs font-bold mb-1.5 flex items-center gap-1.5" style="color:var(--primary)">
                                        <i class="fa-solid fa-calendar-day"></i> {{ $ag->tanggal_mulai->translatedFormat('d F Y') }} @if($ag->jam_mulai) · {{ $ag->jam_mulai }} @endif
                                    </p>
                                @endif
                                <h3 class="text-lg font-extrabold leading-snug" style="color:var(--ink)">{{ $ag->judul }}</h3>
                                <p class="text-sm mt-2 line-clamp-3" style="color:var(--muted)">{{ $ag->deskripsi ?: 'Tidak ada rincian deskripsi kegiatan.' }}</p>
                            </div>

                            @if ($ag->lokasi)
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full mt-4 self-start"
                                      style="background:rgba(47,107,58,.1);color:var(--primary)">
                                    <i class="fa-solid fa-location-dot"></i> {{ $ag->lokasi }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section tight py-[66px] max-[640px]:py-[42px]">
    <div class="container">
        <div class="cta" data-aos="fade-up">
            <div class="kicker !text-[#d9ecff]">Punya agenda?</div>
            <h2>Usulkan kegiatan untuk desa.</h2>
            <p class="mt-3.5">Hubungi pengurus BUMDes atau perangkat desa untuk mendaftarkan kegiatan unit / komunitas Anda di agenda desa.</p>
            <div class="flex flex-wrap items-center gap-3 mt-7">
                <a class="btn secondary" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $appSettings->telepon ?? '628123456789') }}" target="_blank" rel="noreferrer">
                    Hubungi via WhatsApp
                </a>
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
