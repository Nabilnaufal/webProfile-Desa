@extends('layouts.admin')

@section('title', 'Profil Desa')
@section('active', 'profile')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Profil Desa'])
@endsection

@section('content')
    <div class="card card-body p-(--panel-padding)">
      <div class="kicker">
        Konten utama</div>
      <h1>Edit profil desa</h1>
      <form class="mt-6.5">
        <label class="label">Judul sambutan</label>
        <input class="input" value="Bertumbuh bersama, menjaga yang berharga.">
        <label class="label mt-4.5">Sejarah desa</label>
        <textarea class="textarea">Sukamaju dibentuk dari semangat warga untuk merawat tanah, air, dan hubungan antar keluarga.</textarea>
        <button class="btn mt-5" type="button">Simpan perubahan</button>
      </form>
    </div>
@endsection
