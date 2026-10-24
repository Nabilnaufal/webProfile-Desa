@extends('layouts.admin')

@section('title', 'Pengaturan User')
@section('active', 'users')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Pengaturan Akun'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
      <div>
        <div class="kicker">Manajemen Akses</div>
        <h1>Daftar User</h1>
      </div>
      <div class="flex flex-wrap items-center gap-3">
        <a class="btn ghost" href="{{ route('admin.account.profile') }}"><i class="fa-solid fa-user mr-2"></i>Profile Saya</a>
        <a class="btn" href="{{ route('admin.users.create') }}"><i class="fa-solid fa-user-plus mr-2"></i>Tambah User</a>
      </div>
    </div>

    <div class="card card-body p-(--panel-padding)">
      <div class="table-wrap overflow-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status Akun</th>
              <th>Status Verifikasi Email</th>
              <th>Tanggal Dibuat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $item)
              @php
                $roleLabel = match ($item->role) {
                    \App\Models\User::ROLE_SUPERADMIN => 'Superadmin',
                    \App\Models\User::ROLE_ADMIN => 'Admin',
                    default => ucfirst((string) $item->role),
                };
              @endphp
              <tr>
                <td class="font-semibold">{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>
                  <span class="badge" style="{{ $item->isSuperadmin() ? 'background: rgba(124, 58, 237, 0.15); color: #6d28d9;' : 'background: rgba(35, 107, 56, 0.15); color: #236b38;' }}">
                    {{ $roleLabel }}
                  </span>
                </td>
                <td>
                  @if ($item->isActive())
                    <span class="badge" style="background: rgba(35, 107, 56, 0.15); color: #236b38;">Aktif</span>
                  @else
                    <span class="badge" style="background: rgba(220, 38, 38, 0.15); color: #dc2626;">Nonaktif</span>
                  @endif
                </td>
                <td>
                  @if ($item->hasVerifiedEmail())
                    <span class="badge" style="background: rgba(35, 107, 56, 0.15); color: #236b38;">Terverifikasi</span>
                  @else
                    <span class="badge" style="background: rgba(220, 38, 38, 0.15); color: #dc2626;">Belum Verifikasi</span>
                  @endif
                </td>
                <td>{{ $item->created_at?->translatedFormat('d F Y H:i') ?? '-' }}</td>
                <td>
                  @if ($item->isAdmin())
                    <form method="POST" action="{{ route('admin.users.status', $item) }}"
                        onsubmit="return confirm('{{ $item->isActive() ? 'Nonaktifkan' : 'Aktifkan' }} akun admin ini?')">
                      @csrf
                      @method('PATCH')
                      <button class="btn ghost text-xs {{ $item->isActive() ? 'text-red-600 hover:text-red-700' : 'text-emerald-700' }}" type="submit">
                        <i class="fa-solid {{ $item->isActive() ? 'fa-user-slash' : 'fa-user-check' }} mr-1"></i>
                        {{ $item->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                      </button>
                    </form>
                  @else
                    <span class="meta">Superadmin dilindungi</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center py-6 text-gray-400">Belum ada user.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
@endsection
