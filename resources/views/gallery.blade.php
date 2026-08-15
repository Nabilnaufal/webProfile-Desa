@extends('layouts.public')

@section('title', 'Galeri — Desa Marindal 2')
@section('active', 'gallery')

@section('content')
    <div
        class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
        <a href="{{ route('home') }}">Home</a>
        / Galeri
    </div>
    <section class="page-hero" data-aos="fade-up">
        <div class="container">
            <div class="kicker">Potret desa</div>
            <h1>Galeri {{ $appSettings->nama_desa }}</h1>
            <p>Momen kecil, kerja bersama, dan lanskap yang kami jaga.</p>
        </div>
    </section>

    <section class="section py-16 max-[640px]:py-10">
        <div class="container">
            <!-- Filter Kategori -->
            <div class="flex flex-wrap items-center justify-center gap-2 mb-10" data-aos="fade-up">
                <button type="button" data-filter="all"
                    class="gallery-filter-btn active px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 bg-[var(--primary)] text-white shadow-sm">
                    Semua
                </button>
                <button type="button" data-filter="Panorama"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 bg-slate-100 text-slate-700 hover:bg-slate-200">
                    Panorama
                </button>
                <button type="button" data-filter="Kegiatan"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 bg-slate-100 text-slate-700 hover:bg-slate-200">
                    Kegiatan
                </button>
                <button type="button" data-filter="UMKM"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 bg-slate-100 text-slate-700 hover:bg-slate-200">
                    UMKM
                </button>
                <button type="button" data-filter="Fasilitas"
                    class="gallery-filter-btn px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 bg-slate-100 text-slate-700 hover:bg-slate-200">
                    Fasilitas
                </button>
            </div>

            <!-- Grid Galeri Foto -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Foto 1 -->
                @foreach ($data as $item)
                    <figure
                        class="gallery-item group bg-white border border-[var(--line)] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col cursor-pointer"
                        data-category="{{ $item->kategori }}" data-aos="fade-up">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                            <span
                                class="absolute top-3 left-3 bg-[var(--primary)]/90 backdrop-blur-md text-white text-xs font-semibold px-3 py-1 rounded-full shadow-sm z-10">
                                {{ $item->kategori }}
                            </span>
                            <img data-gallery-image data-title="{{ $item->judul }}" data-category="{{ $item->Kategori }}"
                                data-date="{{ $item->tanggal_kegiatan }}" data-caption="{{ $item->caption }}"
                                src="{{ asset('images/' . $item->foto) }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                        </div>
                        <figcaption class="p-5 flex flex-col flex-grow justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs text-[var(--muted)] mb-2">
                                    <span><i class="fa-regular fa-calendar mr-1"></i>{{ $item->tanggal_kegiatan }} </span>
                                </div>
                                <h3
                                    class="font-bold text-lg text-[var(--ink)] group-hover:text-[var(--primary)] transition-colors">
                                    {{ $item->judul }}
                                </h3>
                                <p class="text-sm text-[var(--muted)] mt-2 line-clamp-2 leading-relaxed">
                                    {{ $item->caption }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            {{-- Pagination --}}
            @if (isset($data) && $data->hasPages())
                <div class="mt-12">
                    {{ $data->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

@section('after_main')
    <div id="lightbox" class="modal" aria-hidden="true">
        <div
            class="modal-card max-w-3xl bg-white rounded-3xl p-6 relative overflow-hidden shadow-2xl border border-slate-100">
            <button
                class="close absolute top-4 right-4 z-20 w-9 h-9 flex items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors"
                data-modal-close aria-label="Tutup">✕</button>
            <div class="flex flex-col gap-4">
                <div
                    class="relative overflow-hidden rounded-2xl bg-slate-900 max-h-[60vh] flex items-center justify-center">
                    <img id="lightbox-image" class="w-full h-full object-contain max-h-[60vh]" src=""
                        alt="" />
                    <span id="lightbox-category"
                        class="absolute top-4 left-4 bg-[var(--primary)]/90 backdrop-blur-md text-white text-xs font-semibold px-3.5 py-1.5 rounded-full shadow-md z-10"></span>
                </div>
                <div class="pt-2 px-1">
                    <div class="flex items-center justify-between gap-4 mb-2 flex-wrap">
                        <h3 id="lightbox-title" class="font-bold text-xl text-[var(--ink)]"></h3>
                        <span id="lightbox-date"
                            class="text-xs font-medium text-[var(--muted)] bg-slate-100 px-3 py-1 rounded-md flex items-center gap-1.5"></span>
                    </div>
                    <p id="lightbox-caption" class="text-sm text-[var(--muted)] leading-relaxed mt-2"></p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterBtns = document.querySelectorAll('.gallery-filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => {
                        b.classList.remove('active', 'bg-[var(--primary)]', 'text-white');
                        b.classList.add('bg-slate-100', 'text-slate-700');
                    });
                    btn.classList.add('active', 'bg-[var(--primary)]', 'text-white');
                    btn.classList.remove('bg-slate-100', 'text-slate-700');

                    const filter = btn.dataset.filter;
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
@endpush
