@extends('layouts.public')

@section('title', 'Kontak — Desa Sukamaju')
@section('active', 'contact')

@section('content')
    <div class="container breadcrumb pt-[34px] pb-2.5 text-[0.86rem] text-[var(--muted)] max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-[var(--primary)]">
      <a href="{{ route('home') }}">Home</a>
      / Kontak</div>
    <section class="page-hero" data-aos="fade-up">
      <div class="container">
        <div class="kicker">
          Mari terhubung</div>
        <h1>Kontak Desa Sukamaju</h1>
        <p>Kami siap mendengar, membantu, dan tumbuh bersama warga.</p>
      </div>
    </section>
    <section class="section py-24 max-[640px]:py-[52px]">
      <div class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-[22px] min-[641px]:gap-[30px]">
        <div data-aos="fade-up" class="card card-body p-[var(--panel-padding)]">
          <div class="kicker">
            Kirim pesan</div>
          <h2>Bagaimana kami bisa membantu?</h2>
          <form class="mt-[24px]">
            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
              <div class="form-field">
                <label class="label" for="name">Nama lengkap</label>
                <input class="input" id="name" required>
              </div>
              <div class="form-field">
                <label class="label" for="email">Email</label>
                <input class="input" id="email" type="email" required>
              </div>
              <div class="form-field full col-span-full">
                <label class="label" for="message">Pesan</label>
                <textarea class="textarea" id="message">
                </textarea>
              </div>
            </div>
            <button class="btn mt-[20px]" type="button" data-demo-toast>Kirim pesan</button>
          </form>
        </div>
        <aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static">
          <div data-aos="fade-up" class="card card-body p-[var(--panel-padding)]">
            <h3>Kantor Desa</h3>
            <p class="mt-[14px]">Jl. Raya Sukamaju No. 1
              <br>
              Kecamatan Makmur, Kabupaten Sejahtera</p>
            <p class="mt-[14px]">
              <strong>(0265) 123-456</strong>
              <br>
              halo@desasukamaju.id</p>
            <p class="mt-[14px]">Senin–Jumat
              <br>
              08.00–15.00 WIB</p>
          </div>
          <div class="map mt-[20px]" data-aos="zoom-in">
            Placeholder Google Maps</div>
        </aside>
      </div>
    </section>
@endsection

@section('after_main')
    <div class="toast" data-toast>
      Terima kasih, pesan Anda siap dikirim.</div>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'compact', 'link' => route('home'), 'label' => 'Kembali ke beranda'])
@endsection
