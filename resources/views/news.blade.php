@extends('layouts.public')

@section('title', 'Berita Desa — Desa Marindal 2')
@section('active', 'news')

@section('content')
    <div
        class="container breadcrumb pt-8.5 pb-2.5 text-[0.86rem] text-(--muted) max-[640px]:pt-6 max-[640px]:pb-2 [&_a]:font-extrabold [&_a]:text-(--primary)">
        <a href="{{ route('home') }}">Home</a>
        / Berita
    </div>
    <section class="page-hero" data-aos="fade-up">
        <div class="container">
            <div class="kicker">
                Kabar terkini</div>
            <h1>Berita Desa</h1>
            <p>Informasi, agenda, dan cerita kolaborasi dari {{ $appSettings->nama_desa }}.</p>
        </div>
    </section>
    <section class="section py-24 max-[640px]:py-13">
        <div class="container public-news-list">
            <div class="public-news-grid">
                @forelse ($data as $item)
                    <a data-aos="fade-up" class="card news-card home-news-card public-news-card"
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
                @empty
                    <div class="card p-(--panel-padding)">
                        <p>Belum ada berita yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            @if (isset($data) && $data->hasPages())
                <div class="public-news-pagination">
                    {{ $data->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'simple'])
@endsection
