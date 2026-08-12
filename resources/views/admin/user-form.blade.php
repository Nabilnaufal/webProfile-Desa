@extends('layouts.admin')

@section('title', 'Form User')
@section('active', 'users')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.users'), 'backLabel' => '← Kembali', 'title' => 'Form User'])
@endsection

@section('content')
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="kicker">
        Akses panel</div>
      <h1>Tambah pengguna admin</h1>
      <form class="mt-[26px]">
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-[18px]">
          <div class="form-field">
            <label class="label">Nama lengkap</label>
            <input class="input" placeholder="Contoh: Operator Konten">
          </div>
          <div class="form-field">
            <label class="label">Email</label>
            <input class="input" type="email" placeholder="operator@desasukamaju.id">
          </div>
          <div class="form-field">
            <label class="label">Role</label>
            <select class="select">
              <option>Editor</option>
              <option>Operator</option>
              <option>Super admin</option>
            </select>
          </div>
          <div class="form-field">
            <label class="label">Status</label>
            <select class="select">
              <option>Aktif</option>
              <option>Nonaktif</option>
              <option>Menunggu undangan</option>
            </select>
          </div>
          <div class="form-field">
            <label class="label">Password awal</label>
            <input class="input" type="password" placeholder="Minimal 8 karakter">
          </div>
          <div class="form-field">
            <label class="label">Konfirmasi password</label>
            <input class="input" type="password">
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Catatan akses</label>
            <textarea class="textarea" placeholder="Contoh: Bertugas mengelola berita dan galeri.">
            </textarea>
          </div>
        </div>
        <div class="actions flex flex-wrap items-center gap-3 mt-7 max-[640px]:gap-2.5 max-[640px]:mt-[22px] max-[420px]:flex-col max-[420px]:items-stretch max-[420px]:[&_.btn]:w-full">
          <a class="btn ghost" href="{{ route('admin.users') }}">Batal</a>
          <button class="btn" type="button">Simpan user</button>
        </div>
      </form>
    </div>
@endsection
