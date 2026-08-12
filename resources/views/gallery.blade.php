@extends('layouts.public')

@section('title', 'Galeri — Desa Sukamaju')
@section('active', 'gallery')

@section('content')
    <div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
      <a href="{{ route('home') }}">Home</a>
      / Galeri</div>
    <section class="page-hero" data-aos="fade-up">
      <div class="container">
        <div class="kicker">
          Potret desa</div>
        <h1>Galeri Sukamaju</h1>
        <p>Momen kecil, kerja bersama, dan lanskap yang kami jaga.</p>
      </div>
    </section>
    <section class="section py-24 max-[640px]:py-[52px]">
      <div class="container">
        <div class="gallery">
          <figure data-aos="fade-up">
            <img
                    data-gallery-image
                    src="https://placehold.co/700x900/c9e4cc/1b4332?text=Sawah+Pagi"
                    alt="Sawah pagi"
                  />
          </figure>
          <figure data-aos="fade-up" data-aos-delay="80">
            <img
                    data-gallery-image
                    src="https://placehold.co/700x540/e9d6c5/1b4332?text=Pasar+Warga"
                    alt="Pasar warga"
                  />
          </figure>
          <figure data-aos="fade-up" data-aos-delay="160">
            <img
                    data-gallery-image
                    src="https://placehold.co/700x760/dde7c7/1b4332?text=Gotong+Royong"
                    alt="Gotong royong"
                  />
          </figure>
          <figure data-aos="fade-up" data-aos-delay="40">
            <img
                    data-gallery-image
                    src="https://placehold.co/700x640/e4f3e5/1b4332?text=Kopi+Lokal"
                    alt="Kopi lokal"
                  />
          </figure>
          <figure data-aos="fade-up" data-aos-delay="120">
            <img
                    data-gallery-image
                    src="https://placehold.co/700x850/d7e7e5/1b4332?text=Pemuda+Desa"
                    alt="Pemuda desa"
                  />
          </figure>
          <figure data-aos="fade-up" data-aos-delay="200">
            <img
                    data-gallery-image
                    src="https://placehold.co/700x520/e8f0db/1b4332?text=Balai+Desa"
                    alt="Balai desa"
                  />
          </figure>
        </div>
      </div>
    </section>
@endsection

@section('after_main')
    <div id="lightbox" class="modal" aria-hidden="true">
      <div class="modal-card">
        <button class="close" data-modal-close aria-label="Tutup">×</button>
        <img id="lightbox-image" src="" alt="" />
      </div>
    </div>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'compact', 'link' => route('contact'), 'label' => 'Hubungi Desa'])
@endsection
