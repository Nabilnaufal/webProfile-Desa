@extends('layouts.admin')

@section('title', 'Pengaturan Akun User')
@section('active', 'users')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Pengaturan Akun'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
      <div>
        <div class="kicker">Akses Panel</div>
        <h1>Profil Admin</h1>
      </div>
      <a class="btn" href="{{ route('admin.users.edit') }}"><i class="fa-solid fa-pen-to-square mr-2"></i>Edit Akun & Password</a>
    </div>

    <div class="card card-body p-(--panel-padding)">
      <div class="table-wrap overflow-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Status Verifikasi Email</th>
              <th>Tanggal Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="font-semibold">{{ $user->name ?? auth()->user()?->name }}</td>
              <td>{{ $user->email ?? auth()->user()?->email }}</td>
              <td>
                @if (auth()->user()?->hasVerifiedEmail())
                  <span class="badge" style="background: rgba(35, 107, 56, 0.15); color: #236b38;">Terverifikasi</span>
                @else
                  <span class="badge" style="background: rgba(220, 38, 38, 0.15); color: #dc2626;">Belum Verifikasi</span>
                @endif
              </td>
              <td>{{ auth()->user()?->created_at ? auth()->user()->created_at->translatedFormat('d F Y H:i') : '-' }}</td>
              <td>
                <a class="btn ghost text-xs" href="{{ route('admin.users.edit') }}"><i class="fa-solid fa-key mr-1"></i> Edit Akun</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
@endsection
