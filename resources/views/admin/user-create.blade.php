@extends('layouts.admin')

@section('title', 'Tambah User')
@section('active', 'users')

@section('topbar')
    @include('partials.admin-topbar-back', [
        'backUrl' => route('admin.users'),
        'backLabel' => '← Pengaturan User',
        'title' => 'Tambah User',
    ])
@endsection

@section('content')
    <div class="card card-body p-(--panel-padding)">
        <div class="kicker">Manajemen Akses</div>
        <h1>Tambah User</h1>
        <p class="meta mt-2">Link verifikasi email akan dikirim setelah user dibuat.</p>

        <form class="mt-6.5" method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
                <div class="form-field">
                    <label class="label" for="name">Nama Lengkap</label>
                    <input id="name" class="input @error('name') border-red-500 @enderror" name="name"
                        value="{{ old('name') }}" required autofocus placeholder="Contoh: Admin Desa">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="label" for="email">Alamat Email</label>
                    <input id="email" class="input @error('email') border-red-500 @enderror" type="email"
                        name="email" value="{{ old('email') }}" required placeholder="admin@example.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="label" for="role">Role</label>
                    <select id="role" class="input @error('role') border-red-500 @enderror" name="role" required>
                        <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role', \App\Models\User::ROLE_ADMIN) === \App\Models\User::ROLE_ADMIN)>Admin</option>
                        <option value="{{ \App\Models\User::ROLE_SUPERADMIN }}" @selected(old('role') === \App\Models\User::ROLE_SUPERADMIN)>Superadmin</option>
                    </select>
                    @error('role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="label" for="password">Password</label>
                    <input id="password" class="input @error('password') border-red-500 @enderror" type="password"
                        name="password" required placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-field">
                    <label class="label" for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" class="input" type="password" name="password_confirmation"
                        required placeholder="Ulangi password">
                </div>
            </div>

            <div class="actions flex flex-wrap items-center gap-3 mt-7">
                <a class="btn ghost" href="{{ route('admin.users') }}">Batal</a>
                <button class="btn" type="submit"><i class="fa-solid fa-user-plus mr-2"></i>Tambah User</button>
            </div>
        </form>
    </div>
@endsection
