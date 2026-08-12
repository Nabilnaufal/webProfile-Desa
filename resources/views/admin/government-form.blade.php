@extends('layouts.admin')

@section('title', 'Form Pemerintahan')
@section('active', 'government')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.government'), 'backLabel' => '← Kembali', 'title' => 'Form Pemerintahan'])
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="kicker">
        Data perangkat</div>
      <h1>Tambah perangkat desa</h1>
      <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
          <div class="form-field">
            <label class="label">Nama lengkap</label>
            <input class="input" placeholder="Contoh: Budi Santoso">
          </div>
          <div class="form-field">
            <label class="label">Jabatan</label>
            <input class="input" placeholder="Contoh: Kepala Desa">
          </div>
          <div class="form-field">
            <label class="label">Nomor kontak</label>
            <input class="input" placeholder="(0265) 123-456">
          </div>
          <div class="form-field">
            <label class="label">Email</label>
            <input class="input" type="email" placeholder="nama@desasukamaju.id">
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Foto profil</label>
            <input class="input" type="file">
            <div class="map !min-h-[150px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">
              Preview foto perangkat</div>
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Deskripsi tugas</label>
            <textarea class="textarea" placeholder="Tuliskan ringkasan tugas dan layanan yang ditangani...">
            </textarea>
          </div>
          <div class="form-field">
            <label class="label">Urutan tampil</label>
            <input class="input" type="number" value="1">
          </div>
          <div class="form-field">
            <label class="label">Status</label>
            <select class="select">
              <option>Aktif</option>
              <option>Nonaktif</option>
              <option>Arsip</option>
            </select>
          </div>
        </div>
        <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
          <a class="btn ghost" href="{{ route('admin.government') }}">Batal</a>
          <button class="btn" type="button">Simpan perangkat</button>
        </div>
      </form>
    </div>
@endsection
