@extends('layouts.public')

@section('title', 'Pemerintahan — Desa Sukamaju')
@section('active', 'government')

@section('content')
    <div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
      <a href="{{ route('home') }}">Home</a>
      / Pemerintahan</div>
    <section class="page-hero" data-aos="fade-up">
      <div class="container">
        <div class="kicker">
          Layanan publik</div>
        <h1>Pemerintahan Desa</h1>
        <p>Temui perangkat desa yang melayani dan bekerja bersama warga.</p>
      </div>
    </section>
    <section class="section py-24 max-[640px]:py-[52px]">
      <div class="container">
        <div class="grid grid-4 gap-[18px] min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4">
          <div class="card">
            <div class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
              <img
                      src="https://placehold.co/500x600/d4ebd6/1b4332?text=Budi"
                      alt="Budi Santoso"
                    />
            </div>
            <div class="card-body p-[var(--panel-padding)]">
              <h3>Budi Santoso</h3>
              <p class="meta">Kepala Desa</p>
              <a
                      class="btn ghost mt-[16px]"

                      href="{{ route('contact') }}">
                Hubungi</a>
            </div>
          </div>
          <div class="card">
            <div class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
              <img
                      src="https://placehold.co/500x600/e0efdc/1b4332?text=Sari"
                      alt="Sari Wulandari"
                    />
            </div>
            <div class="card-body p-[var(--panel-padding)]">
              <h3>Sari Wulandari</h3>
              <p class="meta">Sekretaris Desa</p>
              <a
                      class="btn ghost mt-[16px]"

                      href="{{ route('contact') }}">
                Hubungi</a>
            </div>
          </div>
          <div class="card">
            <div class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
              <img
                      src="https://placehold.co/500x600/e8f0db/1b4332?text=Rizal"
                      alt="Rizal Hidayat"
                    />
            </div>
            <div class="card-body p-[var(--panel-padding)]">
              <h3>Rizal Hidayat</h3>
              <p class="meta">Kaur Keuangan</p>
              <a
                      class="btn ghost mt-[16px]"

                      href="{{ route('contact') }}">
                Hubungi</a>
            </div>
          </div>
          <div class="card">
            <div class="media relative h-[215px] max-[640px]:h-[184px] max-[420px]:h-[168px] [&_img]:h-full [&_img]:w-full [&_img]:saturate-[.9] [&_img]:brightness-[.84] [&_img]:transition-[transform,filter] [&_img]:duration-[420ms] [&_img]:ease-[ease] [&_.badge]:absolute [&_.badge]:left-4 [&_.badge]:top-4 [&_.badge]:bg-[rgba(8,24,18,0.72)] [&_.badge]:backdrop-blur-xl">
              <img
                      src="https://placehold.co/500x600/dfebd7/1b4332?text=Yuni"
                      alt="Yuni Lestari"
                    />
            </div>
            <div class="card-body p-[var(--panel-padding)]">
              <h3>Yuni Lestari</h3>
              <p class="meta">Kaur Pelayanan</p>
              <a
                      class="btn ghost mt-[16px]"

                      href="{{ route('contact') }}">
                Hubungi</a>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="section soft py-24 max-[640px]:py-[52px]">
      <div class="container">
        <div data-aos="fade-up" class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
          <div>
            <div class="kicker">
              Transparansi</div>
            <h2>Administrasi yang terbuka.</h2>
          </div>
          <a class="btn" href="{{ route('contact') }}">Tanya Pelayanan</a>
        </div>
        <div class="grid grid-3 gap-[18px] min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-3">
          <div data-aos="fade-up" class="card card-body p-[var(--panel-padding)]">
            <h3>Pelayanan surat</h3>
            <p class="mt-[10px]">Informasi dokumen dan alur layanan desa.</p>
          </div>
          <div data-aos="fade-up" class="card card-body p-[var(--panel-padding)]">
            <h3>Perencanaan desa</h3>
            <p class="mt-[10px]">Prioritas pembangunan dan program tahunan.</p>
          </div>
          <div data-aos="fade-up" class="card card-body p-[var(--panel-padding)]">
            <h3>Pengaduan warga</h3>
            <p class="mt-[10px]">Sampaikan masukan untuk Sukamaju.</p>
          </div>
        </div>
      </div>
    </section>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'simple'])
@endsection
