@extends('layouts.admin')

@section('title', 'Form Berita')
@section('active', 'news')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.news'), 'backLabel' => '← Kembali', 'title' => 'Form Berita'])
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="kicker">
        Publikasi</div>
      <h1>Tulis berita desa</h1>
      <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
          <div class="form-field full col-span-full">
            <label class="label">Judul berita</label>
            <input class="input" placeholder="Contoh: Musyawarah Desa dorong ketahanan pangan">
          </div>
          <div class="form-field">
            <label class="label">Kategori</label>
            <select class="select">
              <option>Pemerintahan</option>
              <option>Kegiatan</option>
              <option>UMKM</option>
              <option>Warga</option>
            </select>
          </div>
          <div class="form-field">
            <label class="label">Tanggal publikasi</label>
            <input class="input" type="date">
          </div>
          <div class="form-field">
            <label class="label">Penulis</label>
            <input class="input" value="Admin Desa">
          </div>
          <div class="form-field">
            <label class="label">Status</label>
            <select class="select">
              <option>Terbit</option>
              <option>Draft</option>
              <option>Terjadwal</option>
            </select>
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Ringkasan</label>
            <textarea class="textarea" placeholder="Ringkasan singkat yang muncul di kartu berita...">
            </textarea>
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Isi berita</label>
            <textarea class="textarea" placeholder="Tulis isi berita lengkap...">
            </textarea>
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Foto sampul</label>
            <input class="input" type="file">
            <div class="map !min-h-[150px] max-[640px]:!min-h-[230px] max-[420px]:!min-h-[210px] mt-[12px]">
              Preview foto berita</div>
          </div>
        </div>
        <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
          <a class="btn ghost" href="{{ route('admin.news') }}">Batal</a>
          <button class="btn" type="button">Simpan berita</button>
        </div>
      </form>
    </div>
@endsection
