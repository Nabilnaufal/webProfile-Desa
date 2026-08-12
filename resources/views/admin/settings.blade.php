@extends('layouts.admin')

@section('title', 'Settings')
@section('active', 'settings')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Pengaturan'])
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="kicker">
        Konfigurasi situs</div>
      <h1>Pengaturan umum</h1>
      <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
          <div class="form-field">
            <label class="label">Nama desa</label>
            <input class="input" value="Desa Sukamaju">
          </div>
          <div class="form-field">
            <label class="label">Email admin</label>
            <input class="input" value="halo@desasukamaju.id">
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Alamat</label>
            <input class="input" value="Jl. Raya Sukamaju No. 1, Kecamatan Makmur">
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Deskripsi singkat</label>
            <textarea class="textarea">Desa Sukamaju — ruang kolaborasi warga, potensi lokal, dan cerita baik.</textarea>
          </div>
        </div>
        <button class="btn" type="button">Simpan perubahan</button>
      </form>
    </div>
@endsection
