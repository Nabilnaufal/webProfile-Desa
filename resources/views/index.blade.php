@extends('layouts.public')

@section('title', 'Desa Marindal 2 — Bertumbuh Bersama')
@section('active', 'home')

@section('content')
    <section class="hero video-hero">
        <!-- Ganti .video-placeholder ini dengan iframe YouTube saat video sudah siap. -->
        <div class="video-placeholder" aria-hidden="true">
        </div>
        <div class="container hero-content" data-aos="fade-up">
            <span class="eyebrow">Selamat datang di website resmi</span>
            <h1>{{ $nama_desa }}</h1>
            <div
                class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <a class="btn secondary play-cta" href="#">
                    <span class="play-icon">▶</span>
                    <span>Putar Video Profil</span>
                </a>
            </div>
        </div>
    </section>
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
            <div class="grid grid-3 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-3">
                <a data-aos="fade-up" class="card news-card" href="{{ route('news.detail') }}">
                    <div
                        class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                        <img src="https://placehold.co/700x480/c9e4cc/1b4332?text=Musyawarah+Desa" alt="Musyawarah Desa" />
                        <span class="badge">12 Juni 2024</span>
                    </div>
                    <div class="card-body p-(--panel-padding)">
                        <h3>Musyawarah Desa dorong ketahanan pangan</h3>
                        <p class="mt-2.5">Warga menyusun agenda kolaborasi untuk musim tanam berikutnya.</p>
                    </div>
                </a>
                <a data-aos="fade-up" class="card news-card" href="{{ route('news.detail') }}">
                    <div
                        class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                        <img src="https://placehold.co/700x480/dde7c7/1b4332?text=Pasar+Warga" alt="Pasar warga" />
                        <span class="badge">08 Juni 2024</span>
                    </div>
                    <div class="card-body p-(--panel-padding)">
                        <h3>Pasar Minggu hadirkan produk terbaik lokal</h3>
                        <p class="mt-2.5">Ruang temu baru bagi pelaku usaha dan keluarga.</p>
                    </div>
                </a>
                <a data-aos="fade-up" class="card news-card" href="{{ route('news.detail') }}">
                    <div
                        class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                        <img src="https://placehold.co/700x480/e9d6c5/1b4332?text=Pemuda+Desa" alt="Pemuda Desa" />
                        <span class="badge">02 Juni 2024</span>
                    </div>
                    <div class="card-body p-(--panel-padding)">
                        <h3>Pemuda Sukamaju belajar pemasaran digital</h3>
                        <p class="mt-2.5">Pelatihan dibuka untuk memperluas jangkauan produk desa.</p>
                    </div>
                </a>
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
