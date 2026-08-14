@extends('layouts.admin')

@section('title', 'Profil Desa')
@section('active', 'profile')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.dashboard'),
        'backLabel' => '← Dashboard',
        'title' => 'Profil Desa',
    ])
@endsection

@section('content')
    <div class="card card-body p-(--panel-padding)">
        <div class="kicker">
            Konten utama</div>
        <h1>Edit profil desa</h1>
        <form class="mt-6.5" action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
                <div class="form-field full col-span-full">
                    <label class="label">Judul sambutan</label>
                    <input class="input" name="judul" value="{{ old('judul', $data->judul) }}">
                </div>
                <div class="form-field full col-span-full">
                    <label class="label">Sejarah desa</label>
                    <textarea class="textarea" name="sejarah">"{{ old('sejarah', $data->sejarah) }}"</textarea>
                </div>
                <div class="form-field">
                    <label class="label">Total jiwa penduduk</label>
                    <input class="input" type="text" name="total_penduduk"
                        value="{{ old('total_penduduk', $data->total_penduduk) }}" placeholder="Contoh: 8.420">
                </div>
                <div class="form-field">
                    <label class="label">Total kepala keluarga</label>
                    <input class="input" type="text" name="total_kepala_keluarga"
                        value="{{ old('total_kepala_keluarga', $data->total_kepala_keluarga) }}"
                        placeholder="Contoh: 2.386">
                </div>
                <div class="form-field">
                    <label class="label">Hektar luas desa</label>
                    <input class="input" type="text" name="luas" value="{{ old('luas', $data->luas) }}"
                        placeholder="Contoh: 1.245">
                </div>
                <div class="form-field">
                    <label class="label">Total layanan publik</label>
                    <input class="input" type="text" name="layanan_publik"
                        value="{{ old('layanan_publik', $data->layanan_publik) }}" placeholder="Contoh: 18">
                </div>
                <div class="form-field">
                    <label class="label">Total berapa dusun</label>
                    <input class="input" type="text" name="dusun" value="{{ old('dusun', $data->dusun) }}"
                        placeholder="Contoh: 4">
                </div>
                <div class="form-field">
                    <label class="label">Jumlah kelompok tani</label>
                    <input class="input" type="text" name="kelompok_tani"
                        value="{{ old('kelompok_tani', $data->kelompok_tani) }}" placeholder="Contoh: 12">
                </div>
                <div class="form-field">
                    <label class="label">Jumlah destinasi alam</label>
                    <input class="input" type="text" name="destinasi_alam"
                        value="{{ old('destinasi_alam', $data->destinasi_alam) }}" placeholder="Contoh: 3">
                </div>
                <div class="form-field">
                    <label class="label">Jumlah UMKM aktif</label>
                    <input class="input" type="text" name="jumlah_umkm"
                        value="{{ old('jumlah_umkm', $data->jumlah_umkm) }}" placeholder="Contoh: 86">
                </div>
            </div>
            <button class="btn mt-5" type="submit">Simpan perubahan</button>
        </form>
    </div>
@endsection
