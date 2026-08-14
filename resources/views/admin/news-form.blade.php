@extends('layouts.admin')

@section('title', 'Form Berita')
@section('active', 'news')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.news'),
        'backLabel' => '← Kembali',
        'title' => 'Form Berita',
    ])
@endsection

@section('content')
    @php
        $isEdit = isset($news);
    @endphp
    <div class="card card-body p-(--panel-padding)">
        <div class="kicker">
            Data perangkat</div>
        <h1>{{ $isEdit ? 'Edit Berita Desa' : 'Tulis Berita Desa' }}</h1>
        <form class="mt-6.5" method="POST" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.news.update', $news) : route('admin.news.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <form class="mt-6.5">
                <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
                    <div class="form-field full col-span-full">
                        <label class="label">Judul berita</label>
                        <input class="input" name="judul" placeholder="Contoh: Musyawarah Desa dorong ketahanan pangan"
                            value="{{ old('judul', $news->judul ?? '') }}" required>
                    </div>

                    <div class="form-field">
                        <label class="label">Tanggal publikasi</label>
                        <input class="input" name="tanggal_publikasi" type="date"
                            value="{{ old('tanggal_publikasi', $news->tanggal_publikasi ?? '') }}" required>
                    </div>
                    <div class="form-field">
                        <label class="label">Penulis</label>
                        <input class="input" name="penulis" value="Admin Desa"
                            value="{{ old('penulis', $news->penulis ?? '') }}" required>
                    </div>

                    <div class="form-field full col-span-full">
                        <label class="label">Ringkasan</label>
                        <textarea class="textarea" name="ringkasan" placeholder="Ringkasan singkat yang muncul di kartu berita...">
                            {{ old('ringkasan', $news->ringkasan ?? '') }}
            </textarea>
                    </div>
                    <div class="form-field full col-span-full">
                        <label class="label">Isi berita</label>
                        <textarea class="textarea" name="isi" placeholder="Tulis isi berita lengkap...">
                             {{ old('ringkasan', $news->ringkasan ?? '') }}
            </textarea>
                    </div>
                    <div class="form-field full col-span-full">
                        <label class="label" for="foto">Foto Sampul</label>
                        <input class="input" id="foto" name="foto" type="file"
                            accept="image/jpeg,image/png,image/jpg">
                        <div id="foto-preview" class="map aspect-square max-w-xs mt-3 overflow-hidden relative">
                            <div id="foto-placeholder"
                                class="flex flex-col items-center gap-2 {{ isset($news) && $news->foto ? 'hidden' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 opacity-40" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                </svg>
                                <span>Preview foto perangkat</span>
                                <span class="text-sm font-normal opacity-60">Pilih file untuk melihat preview</span>
                            </div>
                            <img id="foto-img"
                                src="{{ isset($news) && $news->foto ? asset('images/' . $news->foto) : '' }}"
                                data-has-existing="{{ isset($news) && $news->foto ? 'true' : 'false' }}"
                                data-existing-src="{{ isset($news) && $news->foto ? asset('images/' . $news->foto) : '' }}"
                                alt="Preview"
                                class="{{ isset($news) && $news->foto ? '' : 'hidden' }} w-full h-full object-cover absolute inset-0 rounded-[20px]">
                        </div>
                    </div>
                </div>
                <div
                    class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                    <a class="btn ghost" href="{{ route('admin.news') }}">Batal</a>
                    <button class="btn" type="submit">{{ $isEdit ? 'Simpan perubahan' : 'Simpan Berita' }}</button>
                </div>
            </form>
    </div>
@endsection
