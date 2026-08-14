@extends('layouts.public')

@section('title', 'Musyawarah Desa Dorong Ketahanan Pangan')
@section('active', 'news')

@section('content')
    <div
        class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
        <a href="{{ route('news') }}">Berita</a>
        / Musyawarah Desa
    </div>
    <section class="section py-24 max-[640px]:py-13">
        <div
            class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-5.5 min-[641px]:gap-7.5">
            <article data-aos="fade-up">
                <span class="badge">{{ $news->tanggal_publikasi }} @ {{ $news->penulis }}</span>
                <h1 class="mt-4.5">{{ $news->judul }}</h1>
                <p class="mt-4">{{ $news->ringkasan }}</p>
                <div class="photo mt-7.5 min-h-[430px] max-[640px]:min-h-65! max-[420px]:min-h-57.5!">
                    <img src="{{ asset('images/' . $news->foto) }}" alt="Musyawarah Desa Sukamaju">
                </div>
                <div class="mt-7.5 grid gap-4.5 min-w-0 max-[640px]:gap-3.5">
                    <p>{{ $news->isi }}</p>

                </div>
                <div
                    class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                    <a class="btn ghost" href="{{ route('news') }}">← Kembali ke berita</a>
                    <button class="btn" data-demo-toast>Bagikan artikel</button>
                </div>
            </article>
            <aside data-aos="fade-left" class="sidebar sticky top-28 self-start max-[960px]:static">

            </aside>
        </div>
    </section>
@endsection

@section('after_main')
    <div class="toast" data-toast>
        Artikel siap dibagikan.</div>
@endsection

@section('footer')
    @include('partials.public-footer', [
        'type' => 'compact',
        'link' => route('news'),
        'label' => '← Kembali ke Berita',
    ])
@endsection
