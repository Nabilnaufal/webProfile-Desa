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

    <div class="card card-body p-(--panel-padding)">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Foto 1 -->
            @foreach ($data as $item)
                <figure
                    class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
                    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/' . $item->foto) }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span
                            class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
                            {{ $item->kategori }}
                        </span>
                    </div>
                    <figcaption class="p-4 flex flex-col justify-between flex-grow">
                        <div>
                            <h3 class="font-bold text-base text-[var(--ink)]">{{ $item->judul }}</h3>
                            <p class="text-xs text-[var(--muted)] mt-1">{{ 'Diunggah Pada ' . $item->tanggal_kegiatan }}
                            </p>
                        </div>
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
                            <a href="{{ route('admin.gallery.edit', $item) }}" title="Edit Data"
                                class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus Data"
                                    onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()"
                                    class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
    {{-- Pagination --}}
    @if (isset($data) && $data->hasPages())
        <div class="mt-12">
            {{ $data->links() }}
        </div>
    @endif

@endsection
