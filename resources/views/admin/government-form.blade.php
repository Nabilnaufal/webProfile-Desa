@php
    $isEdit = isset($isEdit)
        ? $isEdit
        : request('action') === 'edit' || request('mode') === 'edit' || request()->has('edit');
    $formTitle = $isEdit ? 'Edit perangkat desa' : 'Tambah perangkat desa';
@endphp

@extends('layouts.admin')

@section('title', $formTitle)
@section('active', 'government')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.government.index'),
        'backLabel' => '← Kembali',
        'title' => $formTitle,
    ])
@endsection

@section('content')
    @php
        $isEdit = isset($pemerintahan);
    @endphp
    <div class="card card-body p-(--panel-padding)">
        <div class="kicker">
            Data perangkat</div>
        <h1>{{ $isEdit ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa' }}</h1>
        <form class="mt-6.5" method="POST" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.government.update', $pemerintahan) : route('admin.government.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
                <div class="form-field">
                    <label class="label" for="nama">Nama lengkap</label>
                    <input class="input" id="nama" name="nama_lengkap" placeholder="Contoh: Budi Santoso"
                        value="{{ old('nama_lengkap', $pemerintahan->nama_lengkap ?? '') }}" required>
                </div>
                <div class="form-field">
                    <label class="label" for="jabatan">Jabatan</label>
                    <select class="select" id="jabatan" name="jabatan">
                        <option value="" disabled selected>-- Pilih Jabatan --</option>
                        @foreach (['kepala desa', 'sekretaris desa', 'kaur keuangan', 'kaur umum dan perencanaan', 'kasi pemerintahan', 'kasi kesejahteraan dan pelayanan', 'kepala dusun'] as $jabatan)
                            <option value="{{ $jabatan }}" @selected(old('jabatan', $pemerintahan->jabatan ?? '') === $jabatan)>
                                {{ ucwords($jabatan) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field full col-span-full">
                    <label class="label" for="foto">Foto profil</label>
                    <input class="input" id="foto" name="foto" type="file"
                        accept="image/jpeg,image/png,image/jpg">
                    <div id="foto-preview" class="map aspect-square max-w-xs mt-3 overflow-hidden relative">
                        <div id="foto-placeholder" class="flex flex-col items-center gap-2 {{ isset($pemerintahan) && $pemerintahan->foto ? 'hidden' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 opacity-40" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                            </svg>
                            <span>Preview foto perangkat</span>
                            <span class="text-sm font-normal opacity-60">Pilih file untuk melihat preview</span>
                        </div>
                        <img id="foto-img" src="{{ isset($pemerintahan) && $pemerintahan->foto ? asset('images/' . $pemerintahan->foto) : '' }}"
                            data-has-existing="{{ isset($pemerintahan) && $pemerintahan->foto ? 'true' : 'false' }}"
                            data-existing-src="{{ isset($pemerintahan) && $pemerintahan->foto ? asset('images/' . $pemerintahan->foto) : '' }}"
                            alt="Preview"
                            class="{{ isset($pemerintahan) && $pemerintahan->foto ? '' : 'hidden' }} w-full h-full object-cover absolute inset-0 rounded-[20px]">
                    </div>
                </div>
                <div class="form-field full col-span-full">
                    <label class="label" for="deskripsi">Deskripsi tugas</label>
                    <textarea class="textarea" id="deskripsi" name="deskripsi_tugas"
                        placeholder="Tuliskan ringkasan tugas dan layanan yang ditangani...">{{ old('deskripsi_tugas', $pemerintahan->deskripsi_tugas ?? '') }}</textarea>
                </div>
            </div>
            <div
                class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
                <a class="btn ghost" href="{{ route('admin.government.index') }}">Batal</a>
                <button class="btn" type="submit">{{ $isEdit ? 'Simpan perubahan' : 'Simpan perangkat' }}</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const input = document.getElementById('foto');
            const img = document.getElementById('foto-img');
            const placeholder = document.getElementById('foto-placeholder');

            if (!input || !img || !placeholder) return;

            const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB
            const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/jpg'];
            const isEdit = {{ isset($pemerintahan) ? 'true' : 'false' }};

            // Live preview on change
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (!ALLOWED_TYPES.includes(file.type) && !file.type.startsWith('image/')) {
                        alert('Format file tidak didukung! Harap pilih gambar dengan format JPG, JPEG, atau PNG.');
                        input.value = '';
                        resetPreview();
                        return;
                    }

                    if (file.size > MAX_FILE_SIZE) {
                        const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                        alert(`Ukuran foto terlalu besar (${fileSizeMB} MB)! Maksimal ukuran foto adalah 2 MB.`);
                        input.value = '';
                        resetPreview();
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        img.src = ev.target.result;
                        img.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    resetPreview();
                }
            });

            // Submit validation fallback
            if (form) {
                form.addEventListener('submit', function(e) {
                    const file = input.files[0];

                    if (!isEdit && !file) {
                        e.preventDefault();
                        alert('Gagal menyimpan: Harap pilih file foto terlebih dahulu.');
                        input.focus();
                        return false;
                    }

                    if (file) {
                        if (!ALLOWED_TYPES.includes(file.type) && !file.type.startsWith('image/')) {
                            e.preventDefault();
                            alert('Gagal menyimpan: Format file tidak didukung. Harap gunakan format JPG, JPEG, atau PNG.');
                            return false;
                        }

                        if (file.size > MAX_FILE_SIZE) {
                            e.preventDefault();
                            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                            alert(`Gagal menyimpan: Ukuran foto (${fileSizeMB} MB) melebihi batas maksimal 2 MB.`);
                            return false;
                        }
                    }
                });
            }

            function resetPreview() {
                const hasExistingPhoto = img.dataset.hasExisting === 'true';
                if (hasExistingPhoto) {
                    img.src = img.dataset.existingSrc;
                    img.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                } else {
                    img.src = '';
                    img.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                }
            }
        });
    </script>
@endpush
