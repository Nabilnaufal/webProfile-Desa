@extends('layouts.admin')

@section('title', 'Settings')
@section('active', 'settings')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.dashboard'),
        'backLabel' => '← Dashboard',
        'title' => 'Pengaturan',
    ])
@endsection

@section('content')
    <div class="card card-body p-(--panel-padding)">
        <div class="kicker">
            Konfigurasi situs</div>
        <h1>Pengaturan umum</h1>
        <form class="mt-6.5" action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
                <div class="form-field">
                    <label class="label">Nama desa</label>
                    <input class="input" name="nama_desa" value="{{ old('nama_desa', $setting->nama_desa) }}">
                </div>
                <div class="form-field">
                    <label class="label">Email admin</label>
                    <input class="input" name="email"value="{{ old('email', $setting->email) }}">
                </div>
                <div class="form-field full col-span-full">
                    <label class="label">Alamat</label>
                    <input class="input" name="alamat" value="{{ old('alamat', $setting->alamat) }}">
                </div>
                <div class="form-field full col-span-full">
                    <label class="label">Deskripsi singkat</label>
                    <textarea name="deskripsi" class="textarea">{{ old('deskripsi', $setting->deskripsi) }}</textarea>
                </div>
                <div class="form-field full col-span-full">
                    <label class="label" for="logo">Logo desa</label>
                    <input class="input" id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/jpg,image/webp">
                    <div id="logo-preview" class="map aspect-square max-w-xs mt-3 overflow-hidden relative">
                        <div id="logo-placeholder"
                            class="flex flex-col items-center justify-center gap-2 h-full {{ $setting->logo ? 'hidden' : '' }}">
                            <span class="brand-mark">DS</span>
                            <span>Preview logo desa</span>
                            <span class="text-sm font-normal opacity-60">Pilih file untuk melihat preview</span>
                        </div>
                        <img id="logo-img"
                            src="{{ $setting->logo ? asset('images/' . $setting->logo) : '' }}"
                            data-has-existing="{{ $setting->logo ? 'true' : 'false' }}"
                            data-existing-src="{{ $setting->logo ? asset('images/' . $setting->logo) : '' }}"
                            alt="Preview logo desa"
                            class="{{ $setting->logo ? '' : 'hidden' }} w-full h-full object-contain absolute inset-0 rounded-[20px] p-5">
                    </div>
                    <p class="meta mt-2">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                </div>
                <div class="form-field">
                    <label class="label" for="tiktok_url">Link TikTok</label>
                    <input class="input" id="tiktok_url" name="tiktok_url" type="url"
                        placeholder="https://www.tiktok.com/@akun" value="{{ old('tiktok_url', $setting->tiktok_url) }}">
                </div>
                <div class="form-field">
                    <label class="label" for="facebook_url">Link Facebook</label>
                    <input class="input" id="facebook_url" name="facebook_url" type="url"
                        placeholder="https://www.facebook.com/akun" value="{{ old('facebook_url', $setting->facebook_url) }}">
                </div>
                <div class="form-field full col-span-full">
                    <label class="label" for="instagram_url">Link Instagram</label>
                    <input class="input" id="instagram_url" name="instagram_url" type="url"
                        placeholder="https://www.instagram.com/akun" value="{{ old('instagram_url', $setting->instagram_url) }}">
                </div>
            </div>
            <button class="btn" type="submit">Simpan perubahan</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('logo');
            const img = document.getElementById('logo-img');
            const placeholder = document.getElementById('logo-placeholder');

            if (!input || !img || !placeholder) return;

            input.addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (!file) {
                    resetPreview();
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Format file tidak didukung. Silakan pilih gambar.');
                    input.value = '';
                    resetPreview();
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran logo terlalu besar. Maksimal ukuran adalah 2 MB.');
                    input.value = '';
                    resetPreview();
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(event) {
                    img.src = event.target.result;
                    img.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });

            function resetPreview() {
                if (img.dataset.hasExisting === 'true') {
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
