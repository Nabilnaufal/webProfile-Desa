@extends('layouts.admin')

@section('title', 'Pemerintahan')
@section('active', 'government')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Pemerintahan'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
      <div>
        <div class="kicker">
          Perangkat desa</div>
        <h1>Pemerintahan</h1>
      </div>
      <a class="btn" href="{{ route('admin.government.form') }}">+ Tambah perangkat</a>
    </div>
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="table-wrap overflow-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Kontak</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Budi Santoso</td>
              <td>Kepala Desa</td>
              <td>(0265) 123-456</td>
              <td>
                <a href="{{ route('admin.government.form') }}">Edit</a>
                ·<a href="#">Hapus</a>
              </td>
            </tr>
            <tr>
              <td>Sari Wulandari</td>
              <td>Sekretaris Desa</td>
              <td>(0265) 123-457</td>
              <td>
                <a href="{{ route('admin.government.form') }}">Edit</a>
                ·<a href="#">Hapus</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
@endsection
