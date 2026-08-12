@extends('layouts.admin')

@section('title', 'Form Galeri')
@section('active', 'gallery')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.gallery'), 'backLabel' => '← Kembali', 'title' => 'Form Galeri'])
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="kicker">
        Media</div>
      <h1>Upload foto galeri</h1>
      <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
          <div class="form-field">
            <label class="label">Judul foto</label>
            <input class="input" placeholder="Contoh: Panorama desa">
          </div>
          <div class="form-field">
            <label class="label">Kategori</label>
            <select class="select">
              <option>Panorama</option>
              <option>Kegiatan</option>
              <option>UMKM</option>
              <option>Fasilitas</option>
            </select>
          </div>
          <div class="form-field">
            <label class="label">Tanggal kegiatan</label>
            <input class="input" type="date">
          </div>
          <div class="form-field">
            <label class="label">Status</label>
            <select class="select">
              <option>Tampil</option>
              <option>Draft</option>
              <option>Arsip</option>
            </select>
          </div>
          <div class="form-field full col-span-full">
            <label class="label">File foto</label>
            <input class="input" type="file">
            <div class="map !min-h-[180px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">
              Preview foto galeri</div>
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Alt text</label>
            <input class="input" placeholder="Deskripsi singkat untuk aksesibilitas">
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Caption</label>
            <textarea class="textarea" placeholder="Cerita pendek tentang foto ini...">
            </textarea>
          </div>
        </div>
        <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
          <a class="btn ghost" href="{{ route('admin.gallery') }}">Batal</a>
          <button class="btn" type="button">Simpan foto</button>
        </div>
      </form>
    </div>
@endsection
