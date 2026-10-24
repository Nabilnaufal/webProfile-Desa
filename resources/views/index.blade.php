@extends('layouts.public')

@section('title', 'Desa Marindal 2 — Bertumbuh Bersama')
@section('active', 'home')

@section('content')
    <section class="hero video-hero overflow-hidden relative min-h-[500px]">
        {{-- YouTube Background Video --}}
        <iframe class="absolute inset-0 w-full h-full object-cover scale-150 pointer-events-none"
                src="https://www.youtube.com/embed/sh7ri8gygg8?autoplay=1&mute=1&loop=1&playlist=sh7ri8gygg8&controls=0&showinfo=0&rel=0&enablejsapi=1"
                title="YouTube video player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>

        <div class="video-placeholder" aria-hidden="true"></div>

        <div class="container hero-content relative z-10" data-aos="fade-up">
            <span class="eyebrow">Selamat datang di website resmi</span>
            <h1>{{ $nama_desa }}</h1>
            <div
                class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <button type="button" class="btn secondary play-cta cursor-pointer flex items-center gap-2" onclick="openVideoModal()">
                    <span class="play-icon">▶</span>
                    <span>Putar Video Profil</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Modal Video Profil YouTube --}}
    <div id="videoModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4 backdrop-blur-md">
        <div class="relative w-full max-w-4xl rounded-2xl bg-slate-950 overflow-hidden shadow-2xl border border-white/20">
            <div class="flex items-center justify-between px-5 py-3.5 bg-slate-900 border-b border-white/10 text-white">
                <span class="text-sm font-extrabold flex items-center gap-2">
                    <i class="fa-solid fa-circle-play text-emerald-400"></i> Video Profil {{ $nama_desa }}
                </span>
                <button type="button" onclick="closeVideoModal()" class="text-slate-400 hover:text-white text-2xl font-bold px-2 py-0.5 leading-none transition-colors">&times;</button>
            </div>
            <div class="relative aspect-video w-full bg-black">
                <iframe id="modalYoutubeIframe" class="w-full h-full" src="" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function openVideoModal() {
        const modal = document.getElementById('videoModal');
        const iframe = document.getElementById('modalYoutubeIframe');
        iframe.src = "https://www.youtube.com/embed/sh7ri8gygg8?autoplay=1&rel=0";
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const iframe = document.getElementById('modalYoutubeIframe');
        iframe.src = "";
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    document.getElementById('videoModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeVideoModal();
        }
    });
    </script>
    @endpush
    <section class="section py-24 max-[640px]:py-13">
        <div
            class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
            <div class="village-carousel" data-carousel data-aos="zoom-in">
                <div class="carousel-track">
                    <figure class="carousel-slide active" data-carousel-slide>
                        <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=84"
                            alt="Hamparan persawahan hijau Desa Marindal" />
                        <figcaption>
                            <span>Panorama desa</span>
                            <strong>Hamparan sawah yang menjadi napas {{ $nama_desa }}.</strong>
                        </figcaption>
                    </figure>
                    <figure class="carousel-slide" data-carousel-slide>
                        <img src="https://placehold.co/900x720/ddebd0/1b4332?text=Kebun+Warga"
                            alt="Kebun warga Desa Marindal" />
                        <figcaption>
                            <span>Kebun warga</span>
                            <strong>Ruang tumbuh hasil bumi dan kerja bersama.</strong>
                        </figcaption>
                    </figure>
                    <figure class="carousel-slide" data-carousel-slide>
                        <img src="https://placehold.co/900x720/e9dec5/1b4332?text=Jalan+Desa"
                            alt="Jalan utama Desa Marindal" />
                        <figcaption>
                            <span>Ruang hidup</span>
                            <strong>Jalan desa yang menghubungkan warga dan peluang.</strong>
                        </figcaption>
                    </figure>
                </div>
                <div class="carousel-controls" aria-label="Kontrol panorama desa">
                    <button class="carousel-btn" type="button" data-carousel-prev aria-label="Slide sebelumnya">‹</button>
                    <div class="carousel-dots" aria-label="Pilih slide panorama">
                        <button class="active" type="button" data-carousel-dot aria-label="Tampilkan panorama desa">
                        </button>
                        <button type="button" data-carousel-dot aria-label="Tampilkan kebun warga">
                        </button>
                        <button type="button" data-carousel-dot aria-label="Tampilkan jalan desa">
                        </button>
                    </div>
                    <button class="carousel-btn" type="button" data-carousel-next aria-label="Slide berikutnya">›</button>
                </div>
            </div>
            <div>
                <div class="kicker">
                    Tentang Desa</div>
                <h2>Rumah bagi cerita baik dan karya warga.</h2>
                <p class="mt-4.5">{{ $nama_desa }} menghadirkan ekosistem desa yang terbuka, ramah, dan produktif. Kami
                    merawat
                    tradisi, menumbuhkan ekonomi kreatif, serta membuka akses informasi publik melalui layanan digital yang
                    mudah.</p>
                <div
                    class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                    <a class="btn" href="{{ route('profile') }}">Kenali Desa Kami</a>
                </div>
            </div>
        </div>
    </section>
    <section class="section tight soft py-16.5 max-[640px]:py-10.5">
        <div class="container">
            <div data-aos="fade-up"
                class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
                <div>
                    <div class="kicker">
                        Dalam angka</div>
                    <h2>{{ $nama_desa }} hari ini</h2>
                </div>
                <p>Data ringkas sebagai jendela transparansi dan kemajuan desa.</p>
            </div>
            <div
                class="grid grid-4 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4">
                <div data-aos="fade-up"
                    class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                    <strong>{{ $data_desa->total_penduduk }}</strong>
                    <span>Jiwa penduduk</span>
                </div>
                <div data-aos="fade-up"
                    class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                    <strong>{{ $data_desa->total_kepala_keluarga }}</strong>
                    <span>Kepala keluarga</span>
                </div>
                <div data-aos="fade-up"
                    class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                    <strong>{{ $data_desa->luas }}</strong>
                    <span>Hektare luas desa</span>
                </div>
                <div data-aos="fade-up"
                    class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                    <strong>{{ $data_desa->layanan_publik }}</strong>
                    <span>Layanan publik</span>
                </div>
            </div>
        </div>
    </section>
    <section class="section py-24 max-[640px]:py-13">
        <div class="container">
            <div data-aos="fade-up"
                class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
                <div>
                    <div class="kicker">
                        Kabar desa</div>
                    <h2>Cerita terbaru dari {{ $nama_desa }}.</h2>
                </div>
                <a class="btn ghost" href="{{ route('news') }}">Baca Semua Berita</a>
            </div>
            <div class="home-news-carousel">
                <div class="grid grid-3 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-3 home-news-grid"
                    aria-label="Berita terbaru">
                @foreach ($news as $item)
                    <a data-aos="fade-up" class="card news-card home-news-card"
                        href="{{ route('news.show', $item) }}">
                        <div class="home-news-card-media">
                            <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->judul }}" />
                        </div>
                        <div class="card-body home-news-card-body">
                            <div>
                                <h3 class="home-news-card-title">{{ $item->judul }}</h3>
                                <p class="home-news-card-summary">{{ $item->ringkasan }}</p>
                            </div>
                            <div class="home-news-card-footer">
                                <span class="home-news-card-author">
                                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                                    <span>{{ $item->penulis }}</span>
                                </span>
                                <time class="home-news-card-date" datetime="{{ $item->tanggal_publikasi }}">
                                    {{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('d M Y') }}
                                </time>
                            </div>
                        </div>
                    </a>
                @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="section tight py-16.5 max-[640px]:py-10.5">
        <div class="container">
            <div class="cta" data-aos="fade-up">
                <div data-aos="fade-up"
                    class="section-header m-0 flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
                    <div>
                        <div class="kicker text-[#d9ecff]!">
                            Potensi warga</div>
                        <h2>Kunjungi website Unit Desa & UMKM.</h2>
                        <p class="mt-3.5">Lihat unit desa, UMKM, dan produk unggulan warga.</p>
                    </div>
                    <a class="btn secondary" href="#">Buka Unit Desa & UMKM</a>
                </div>
            </div>
            <div class="cta mt-4.5" data-aos="fade-up">
                <div
                    class="section-header m-0 flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
                    <div>
                        <div class="kicker text-[#d9ecff]!">
                            Mari berkunjung</div>
                        <h2>Temukan alasan untuk kembali.</h2>
                        <p class="mt-3.5">Dari kebun, karya, hingga senyum warga — {{ $nama_desa }} selalu punya cerita
                            baru.</p>
                    </div>
                    <a class="btn secondary" href="{{ route('contact') }}">Hubungi Desa</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.public-footer')
@endsection
