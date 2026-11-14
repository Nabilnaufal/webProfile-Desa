@extends('layouts.public')

@section('title', 'Pemerintahan — Desa Marindal 2')
@section('active', 'government')

@section('content')
    <div
        class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
        <a href="{{ route('home') }}">Home</a>
        / Pemerintahan
    </div>
    <section class="page-hero" data-aos="fade-up">
        <div class="container">
            <div class="kicker">
                Layanan publik</div>
            <h1>Pemerintahan Desa</h1>
            <p>Temui perangkat desa yang melayani dan bekerja bersama warga.</p>
        </div>
    </section>
    <section class="section py-24 max-[640px]:py-13">
        <div class="container">
            <div
                class="grid grid-4 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4">
                @foreach ($kabinet as $item)
                    <div class="card">
                        <div
                            class="media relative h-[350px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                            <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->nama_lengkap }}" />
                        </div>
                        <div class="card-body p-(--panel-padding)">
                            <h3>{{ $item->nama_lengkap }}</h3>
                            <p class="meta">{{ $item->jabatan }}</p>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section soft py-24 max-[640px]:py-13">
        <div class="container">
            <div data-aos="fade-up"
                class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
                <div>
                    <div class="kicker">
                        Transparansi</div>
                    <h2>Administrasi yang terbuka.</h2>
                </div>
                <a class="btn" href="{{ route('contact') }}">Tanya Pelayanan</a>
            </div>
            <div class="grid grid-3 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-3">
                <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                    <h3>Pelayanan surat</h3>
                    <p class="mt-2.5">Informasi dokumen dan alur layanan desa.</p>
                </div>
                <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                    <h3>Perencanaan desa</h3>
                    <p class="mt-2.5">Prioritas pembangunan dan program tahunan.</p>
                </div>
                <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
                    <h3>Pengaduan warga</h3>
                    <p class="mt-2.5">Sampaikan masukan untuk Desa Marindal 2.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'simple'])
@endsection
