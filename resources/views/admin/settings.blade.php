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
        <form class="mt-6.5" action="{{ route('admin.settings.update') }}" method="POST">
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
                    <textarea name="deskripsi" class="textarea">"{{ old('deskripsi', $setting->deskripsi) }}"</textarea>
                </div>
            </div>
            <button class="btn" type="submit">Simpan perubahan</button>
        </form>
    </div>
@endsection
