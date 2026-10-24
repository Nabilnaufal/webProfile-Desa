@extends('layouts.admin')

@section('title', 'Galeri')
@section('active', 'gallery')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.dashboard'),
        'backLabel' => '← Dashboard',
        'title' => 'Galeri',
    ])
@endsection

@section('content')
    <div
        class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
        <div>
            <div class="kicker">Media</div>
            <h1>Galeri foto</h1>
        </div>
        <a class="btn" href="{{ route('admin.gallery.form') }}">+ Upload foto</a>
    </div>

    <div class="card card-body admin-gallery-panel p-(--panel-padding)">
        <div class="admin-gallery-grid">
            @forelse ($data as $item)
                <figure class="admin-gallery-card group">
                    <div class="admin-gallery-media">
                        <img src="{{ asset('images/' . $item->foto) }}" alt="{{ $item->judul }}">
                        <span class="admin-gallery-category">{{ $item->kategori }}</span>
                        <div class="admin-gallery-shade" aria-hidden="true"></div>

                        <figcaption class="admin-gallery-caption">
                            <h3>{{ $item->judul }}</h3>
                            <p>
                                <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}
                            </p>
                        </figcaption>

                        <div class="admin-gallery-actions" aria-label="Aksi {{ $item->judul }}">
                            <a href="{{ route('admin.gallery.edit', $item) }}" title="Edit data"
                                aria-label="Edit {{ $item->judul }}" class="admin-gallery-action edit">
                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                            </a>
                            <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus data" aria-label="Hapus {{ $item->judul }}"
                                    class="admin-gallery-action delete">
                                    <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </figure>
            @empty
                <div class="admin-gallery-empty">
                    <i class="fa-regular fa-images" aria-hidden="true"></i>
                    <p>Belum ada foto galeri.</p>
                    <a class="btn" href="{{ route('admin.gallery.form') }}">Upload foto pertama</a>
                </div>
            @endforelse
        </div>
    </div>
    {{-- Pagination --}}
    @if (isset($data) && $data->hasPages())
        <div class="mt-12">
            {{ $data->links() }}
        </div>
    @endif

@endsection
