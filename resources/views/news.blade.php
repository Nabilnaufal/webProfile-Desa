@extends('layouts.public')

@section('title', 'Berita Desa — Desa Sukamaju')
@section('active', 'news')

@section('content')
    <div
            class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
      <a href="{{ route('home') }}">Home</a>
      / Berita</div>
    <section class="page-hero" data-aos="fade-up">
      <div class="container">
        <div class="kicker">
          Kabar terkini</div>
        <h1>Berita Desa</h1>
        <p>Informasi, agenda, dan cerita kolaborasi dari Sukamaju.</p>
      </div>
    </section>
    <section class="section py-24 max-[640px]:py-[52px]">
      <div
              class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-[22px] min-[641px]:gap-[30px]">
        <div>
          <div
                  class="grid grid-2 gap-[18px] min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2">
            <a
                    data-aos="fade-up"
                    class="card news-card"
                    href="{{ route('news.detail') }}">
              <div
                      class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                <img
                        src="https://placehold.co/700x480/c9e4cc/1b4332?text=Musyawarah+Desa"
                        alt="Musyawarah Desa"
                      />
                <span class="badge">12 Juni 2024</span>
              </div>
              <div class="card-body p-[var(--panel-padding)]">
                <h3>Musyawarah Desa dorong ketahanan pangan</h3>
                <p class="mt-[10px]">Warga menyusun agenda kolaborasi untuk musim tanam berikutnya.</p>
              </div>
            </a>
            <a
                    data-aos="fade-up"
                    class="card news-card"
                    href="{{ route('news.detail') }}">
              <div
                      class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                <img
                        src="https://placehold.co/700x480/dde7c7/1b4332?text=Pasar+Warga"
                        alt="Pasar warga"
                      />
                <span class="badge">08 Juni 2024</span>
              </div>
              <div class="card-body p-[var(--panel-padding)]">
                <h3>Pasar Minggu hadirkan produk terbaik lokal</h3>
                <p class="mt-[10px]">Ruang temu baru bagi pelaku usaha dan keluarga.</p>
              </div>
            </a>
            <a
                    data-aos="fade-up"
                    class="card news-card"
                    href="{{ route('news.detail') }}">
              <div
                      class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                <img
                        src="https://placehold.co/700x480/e9d6c5/1b4332?text=Pemuda+Desa"
                        alt="Pemuda Desa"
                      />
                <span class="badge">02 Juni 2024</span>
              </div>
              <div class="card-body p-[var(--panel-padding)]">
                <h3>Pemuda Sukamaju belajar pemasaran digital</h3>
                <p class="mt-[10px]">Pelatihan dibuka untuk memperluas jangkauan produk desa.</p>
              </div>
            </a>
            <a
                    data-aos="fade-up"
                    class="card news-card"
                    href="{{ route('news.detail') }}">
              <div
                      class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
                <img
                        src="https://placehold.co/700x480/d3e6e5/1b4332?text=Posyandu"
                        alt="Kegiatan Posyandu"
                      />
                <span class="badge">28 Mei 2024</span>
              </div>
              <div class="card-body p-[var(--panel-padding)]">
                <h3>Posyandu perkuat edukasi gizi keluarga</h3>
                <p class="mt-[10px]">Kader dan orang tua bertukar praktik baik.</p>
              </div>
            </a>
          </div>
        </div>
        <aside
                data-aos="fade-left"
                class="sidebar sticky top-28 self-start max-[960px]:static">
          <div
                  data-aos="fade-up"
                  class="card card-body p-[var(--panel-padding)]">
            <h3>Cari berita</h3>
            <input
                    class="input mt-[15px]"
                    placeholder="Ketik kata kunci..."
                  />
            <h3 class="mt-[28px]">Kategori</h3>
            <div class="tags mt-[14px] flex flex-wrap items-center gap-3">
              <span class="badge">Pemerintahan</span>
              <span class="badge">Kegiatan</span>
              <span class="badge">Ekonomi Lokal</span>
              <span class="badge">Warga</span>
            </div>
          </div>
        </aside>
      </div>
    </section>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'simple'])
@endsection
