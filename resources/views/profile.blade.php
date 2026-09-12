@extends('layouts.public')

@section('title', 'Profil Desa — Desa Marindal 2')
@section('active', 'profile')

@section('content')
    <div
        class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
        <a href="{{ route('home') }}">Home</a>
        / Profil Desa
    </div>
    <section class="page-hero" data-aos="fade-up">
        <div class="container">
            <div class="kicker">
                Tentang kami</div>
            <h1>Profil {{ $appSettings->nama_desa }}</h1>
            <p>Mengenal akar, arah, dan potensi desa yang terus tumbuh.</p>
        </div>
    </section>
    <section class="section py-24 max-[640px]:py-13">
        <div
            class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
            <div>
                <div class="kicker">
                    Sambutan Kepala Desa</div>
                <h2>“{{ $data->judul }}”</h2>
                <p class="mt-4.5">Selamat datang di rumah digital Desa Marindal 2. Semoga ruang ini menjadi jembatan
                    informasi,
                    kolaborasi, dan pelayanan publik yang semakin dekat dengan masyarakat.</p>
                <p class="mt-4.5 font-extrabold text-(--ink)!">{{ $kepala_desa->nama_lengkap }}
                    <br>
                    <span class="meta">Kepala Desa Marindal 2</span>
                </p>
            </div>
            <div class="photo " data-aos="zoom-in">
                <img src="{{ asset('images/' . $kepala_desa->foto) }}" alt="Kepala Desa Marindal 2">
            </div>
        </div>
    </section>
    <section class="section soft py-24 max-[640px]:py-13">
        <div class="container grid grid-2 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2">
            <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                <div class="kicker">
                    Sejarah</div>
                <h2>Berakar pada gotong royong.</h2>
                <p class="mt-4">{{ $data->sejarah }}</p>
            </div>
            <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                <div class="kicker">
                    Arah desa</div>
                <h2>Visi & misi</h2>
                <ul
                    class="list mt-4 grid gap-3 p-0 m-0 list-none [&_li]:flex [&_li]:gap-2.5 [&_li]:before:font-black [&_li]:before:text-(--primary) [&_li]:before:content-['✓']">
                    <li>Pelayanan publik yang terbuka dan mudah.</li>
                    <li>Ekonomi lokal yang kuat dan kreatif.</li>
                    <li>Lingkungan lestari untuk generasi berikutnya.</li>
                </ul>
            </div>
        </div>
    </section>
    <section class="section py-24 max-[640px]:py-13">
        <div
            class="container split grid grid-cols-1 min-[961px]:grid-cols-[1.05fr_0.95fr] gap-7 min-[641px]:gap-14 items-center">
            <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                <div class="kicker">
                    Peta wilayah</div>
                <h2>Ruang hidup Marindal 2.</h2>
                <p class="mt-3.5">Empat dusun dengan karakter dan potensi yang beragam.</p>
                <div class="map mt-6" data-aos="zoom-in">
                    <a href="https://maps.app.goo.gl/LKbaSHC75P73VdEU9">
                        <img src="{{ asset('images/map_marindal2.jpeg') }}" class="rounded-2xl"
                            alt="Peta wilayah Desa Marindal 2">
                    </a>
                </div>
            </div>
            <div>
                <div class="kicker">
                    Potensi desa</div>
                <h2>Dari alam menjadi peluang.</h2>
                <p class="mt-4">Pertanian, wisata alam, kriya, dan kuliner menjadi empat pintu utama ekonomi warga.</p>
                <div class="grid grid-2 mt-6 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2">
                    <div data-aos="fade-up"
                        class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                        <strong>{{ $data->dusun }}</strong>
                        <span>Dusun</span>
                    </div>
                    <div data-aos="fade-up"
                        class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                        <strong>{{ $data->kelompok_tani }}</strong>
                        <span>Kelompok tani</span>
                    </div>
                    <div data-aos="fade-up"
                        class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                        <strong>{{ $data->destinasi_alam }}</strong>
                        <span>Destinasi alam</span>
                    </div>
                    <div data-aos="fade-up"
                        class="card stat p-(--panel-padding) [&_strong]:block [&_strong]:font-['Manrope'] [&_strong]:text-(--primary) [&_strong]:text-[2.1rem] [&_strong]:leading-none max-[640px]:[&_strong]:text-[1.72rem] [&_span]:block [&_span]:mt-2 [&_span]:text-(--muted) [&_span]:text-base">
                        <strong>{{ $data->jumlah_umkm }}</strong>
                        <span>UMKM aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="kabinet" class="section soft py-24 max-[640px]:py-13">
        <div class="container">
            <div class="section-header mb-8.5 max-[640px]:mb-6" data-aos="fade-up">
                <div class="kicker">Kabinet</div>
                <h2>Perangkat Desa Marindal 2.</h2>
                <p class="mt-3.5 max-w-[620px]">Susunan perangkat desa yang bekerja bersama untuk melayani warga.</p>
            </div>
            <div
                class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4 gap-4.5 min-w-0 max-[640px]:gap-3.5">
                @forelse ($kabinet as $item)
                    <div class="card" data-aos="fade-up">
                        <div
                            class="media relative h-[350px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84]">
                            <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->nama_lengkap }}">
                        </div>
                        <div class="card-body p-(--panel-padding)">
                            <h3>{{ $item->nama_lengkap }}</h3>
                            <p class="meta">{{ $item->jabatan }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-(--muted)">Data kabinet belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>
    <section class="section tight py-16.5 max-[640px]:py-10.5">
        <div class="container">
            <div class="cta" data-aos="fade-up">
                <div class="kicker text-[#d9ecff]!">
                    Struktur organisasi</div>
                <h2>Kolaborasi dalam satu arah.</h2>
                <p class="mt-3.5">Kepala desa, perangkat, BPD, dan lembaga kemasyarakatan bekerja bersama dalam pelayanan
                    warga.</p>
            </div>
        </div>
    </section>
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
