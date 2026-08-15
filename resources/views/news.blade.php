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
        <div
            class="container detail-layout grid grid-cols-1 min-[961px]:grid-cols-[minmax(0,1fr)_340px] gap-5.5 min-[641px]:gap-7.5">

            <div class="min-w-0">
                <div class="grid grid-cols-1 min-[641px]:grid-cols-2 gap-4.5 max-[640px]:gap-3.5">

                    @foreach ($data as $item)
                        <a data-aos="fade-up" class="card news-card flex flex-col h-full max-h-[300px] overflow-hidden"
                            href="{{ route('news.show', $item) }}">

                            <div
                                class="media relative h-[200px] min-h-[200px] w-full shrink-0 overflow-hidden
                         [&_img]:block
                         [&_img]:h-full
                        [&_img]:w-full
                        [&_img]:object-cover
                        [&_img]:object-center
                        [&_img]:saturate-[.9]
                        [&_img]:brightness-[.84]
                        [&_img]:transition-[transform,filter]
                        [&_img]:duration-[420ms]
                        [&_img]:ease-[ease]
                        [&_.badge]:absolute
                        [&_.badge]:left-4
                        [&_.badge]:top-4
                      [&_.badge]:bg-[rgba(8,24,18,0.72)]
                        [&_.badge]:backdrop-blur-xl">

                                <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->judul }}" />

                                <span class="badge">
                                    {{ $item->tanggal_publikasi }}
                                </span>
                            </div>

                            <div class="card-body flex-1 flex flex-col overflow-hidden p-(--panel-padding)">
                                <h3 class="line-clamp-2">{{ $item->judul }}</h3>

                                <p class="mt-2.5 line-clamp-3">
                                    {{ $item->ringkasan }}
                                </p>
                            </div>

                        </a>
                    @endforeach

                </div>
            </div>
            {{-- Pagination --}}
            @if (isset($data) && $data->hasPages())
                <div class="mt-12">
                    {{ $data->links() }}
                </div>
            @endif

        </div>
    </section>
@endsection

@section('footer')
    @include('partials.public-footer', ['type' => 'simple'])
@endsection
