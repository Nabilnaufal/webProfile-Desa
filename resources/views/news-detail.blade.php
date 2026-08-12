@extends('layouts.public')

@section('title', 'Musyawarah Desa Dorong Ketahanan Pangan')
@section('active', 'news')

@section('content')
    <div class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
      <a href="{{ route('news') }}">Berita</a>
      / Musyawarah Desa</div>
    <section class="section py-24 max-[640px]:py-13">
      <div class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-5.5 min-[641px]:gap-7.5">
        <article data-aos="fade-up">
          <span class="badge">12 Juni 2024 · Pemerintahan</span>
          <h1 class="mt-4.5">Musyawarah Desa dorong ketahanan pangan</h1>
          <p class="mt-4">Warga menyusun agenda kolaborasi untuk musim tanam berikutnya.</p>
          <div class="photo mt-7.5 min-h-[430px] max-[640px]:min-h-65! max-[420px]:min-h-57.5!">
            <img src="https://placehold.co/1200x720/c9e4cc/1b4332?text=Musyawarah+Desa" alt="Musyawarah Desa Sukamaju">
          </div>
          <div class="mt-7.5 grid gap-4.5 min-w-0 max-[640px]:gap-3.5">
            <p>Musyawarah Desa Sukamaju kembali digelar di balai desa pada Rabu pagi. Forum ini mempertemukan kelompok tani, pelaku UMKM, pemuda, dan perangkat desa untuk menyusun agenda ketahanan pangan.</p>
            <p>Selain membahas jadwal tanam, warga menyepakati penguatan lumbung pangan, pelatihan pengolahan hasil tani, dan pasar mingguan sebagai ruang distribusi yang lebih dekat.</p>
            <p>“Yang kita bangun bukan hanya program, tetapi kebiasaan untuk saling mendukung,” ujar Kepala Desa Sukamaju.</p>
          </div>
          <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
            <a class="btn ghost" href="{{ route('news') }}">← Kembali ke berita</a>
            <button class="btn" data-demo-toast>Bagikan artikel</button>
          </div>
        </article>
        <aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static">
          <div data-aos="fade-up" class="card card-body p-(--panel-padding)">
            <h3>Berita terkait</h3>
            <ul class="list mt-4 grid gap-3 p-0 m-0 list-none [&_li]:flex [&_li]:gap-2.5 [&_li]:before:font-black [&_li]:before:text-(--primary) [&_li]:before:content-['✓']">
              <li>
                <a href="{{ route('news.detail') }}">Pasar Minggu hadirkan produk terbaik lokal</a>
              </li>
              <li>
                <a href="{{ route('news.detail') }}">Pemuda Sukamaju belajar pemasaran digital</a>
              </li>
            </ul>
          </div>
        </aside>
      </div>
    </section>
@endsection

@section('after_main')
    <div class="toast" data-toast>
      Artikel siap dibagikan.</div>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'compact', 'link' => route('news'), 'label' => '← Kembali ke Berita'])
@endsection
