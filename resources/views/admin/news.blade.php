@extends('layouts.admin')

@section('title', 'Berita')
@section('active', 'news')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Berita Desa'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
      <div>
        <div class="kicker">
          Publikasi</div>
        <h1>Berita</h1>
      </div>
      <a class="btn" href="{{ route('admin.news.form') }}">+ Tulis berita</a>
    </div>
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="table-wrap overflow-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Musyawarah Desa dorong ketahanan pangan</td>
              <td>Pemerintahan</td>
              <td>12 Jun 2024</td>
              <td>
                <span class="badge">Terbit</span>
              </td>
              <td>
                <a href="{{ route('admin.news.form') }}">Edit</a>
                ·<a href="#">Hapus</a>
              </td>
            </tr>
            <tr>
              <td>Pasar Minggu hadirkan produk terbaik lokal</td>
              <td>Kegiatan</td>
              <td>08 Jun 2024</td>
              <td>
                <span class="badge">Terbit</span>
              </td>
              <td>
                <a href="{{ route('admin.news.form') }}">Edit</a>
                ·<a href="#">Hapus</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
@endsection
