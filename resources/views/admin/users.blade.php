@extends('layouts.admin')

@section('title', 'Users')
@section('active', 'users')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Users'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
      <div>
        <div class="kicker">
          Akses panel</div>
        <h1>Pengguna admin</h1>
      </div>
      <a class="btn" href="{{ route('admin.users.form') }}">+ Tambah user</a>
    </div>
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="table-wrap overflow-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Admin Desa</td>
              <td>admin@desasukamaju.id</td>
              <td>Super admin</td>
              <td>
                <span class="badge">Aktif</span>
              </td>
              <td>
                <a href="{{ route('admin.users.form') }}">Edit</a>
                ·<a href="#">Hapus</a>
              </td>
            </tr>
            <tr>
              <td>Operator Konten</td>
              <td>operator@desasukamaju.id</td>
              <td>Editor</td>
              <td>
                <span class="badge">Aktif</span>
              </td>
              <td>
                <a href="{{ route('admin.users.form') }}">Edit</a>
                ·<a href="#">Hapus</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
@endsection
