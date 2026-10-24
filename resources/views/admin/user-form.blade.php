@extends('layouts.admin')

@section('title', 'Profil Akun')
@section('active', 'account-profile')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Profil Akun'])
@endsection

@section('content')
    <div class="card card-body p-(--panel-padding)">
      <div class="kicker">Akun Saya</div>
      <h1>Profil Akun</h1>

      @if ($user->hasVerifiedEmail())
        <div class="mt-4 inline-flex items-center gap-2 text-sm text-emerald-700">
          <i class="fa-solid fa-circle-check"></i>
          <span>Email sudah terverifikasi.</span>
        </div>
      @else
        <div class="alert alert-warning mt-4 flex flex-wrap items-center justify-between gap-3">
          <span><i class="fa-solid fa-triangle-exclamation mr-1.5"></i>Email belum terverifikasi.</span>
          <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn ghost text-xs" type="submit">Kirim Email Verifikasi</button>
          </form>
          @if (session('status') === 'verification-link-sent')
            <p class="w-full text-sm text-emerald-700">Link verifikasi baru sudah dikirim ke email Anda.</p>
          @endif
        </div>
      @endif
      
      <form class="mt-6.5" method="POST" action="{{ route('admin.account.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
          <div class="form-field">
            <label class="label">Nama Lengkap</label>
            <input class="input @error('name') border-red-500 @enderror" name="name" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Admin Desa">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div class="form-field">
            <label class="label">Alamat Email</label>
            <input class="input @error('email') border-red-500 @enderror" type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="faqiharif4@gmail.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div class="form-field">
            <label class="label">Password Baru <span class="text-xs text-gray-500 font-normal">(Kosongkan jika tidak diubah)</span></label>
            <div class="relative">
              <input id="admin_password" class="input pr-10 @error('password') border-red-500 @enderror" type="password" name="password" placeholder="Minimal 8 karakter">
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-700 text-sm" onclick="togglePassword('admin_password', 'admin-pass-icon')">
                <i id="admin-pass-icon" class="fa-solid fa-eye"></i>
              </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div class="form-field">
            <label class="label">Konfirmasi Password Baru</label>
            <div class="relative">
              <input id="admin_password_confirmation" class="input pr-10" type="password" name="password_confirmation" placeholder="Ulangi password baru">
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-700 text-sm" onclick="togglePassword('admin_password_confirmation', 'admin-confirm-icon')">
                <i id="admin-confirm-icon" class="fa-solid fa-eye"></i>
              </button>
            </div>
          </div>
        </div>

        <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-5.5 max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
          <a class="btn ghost" href="{{ route('admin.dashboard') }}">Batal</a>
          <button class="btn" type="submit"><i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Perubahan</button>
        </div>
      </form>
    </div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush
