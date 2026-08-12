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
        <div class="form-grid grid grid-cols-1 min-[641px]:grid-cols-2 gap-3.5 min-[641px]:gap-4.5">
          <div class="form-field full col-span-full">
            <label class="label">Judul sambutan</label>
            <input class="input" name="judul_sambutan" value="Bertumbuh bersama, menjaga yang berharga.">
          </div>
          <div class="form-field full col-span-full">
            <label class="label">Sejarah desa</label>
            <textarea class="textarea" name="sejarah_desa">Sukamaju dibentuk dari semangat warga untuk merawat tanah, air, dan hubungan antar keluarga.</textarea>
          </div>
          <div class="form-field">
            <label class="label">Total jiwa penduduk</label>
            <input class="input" type="text" name="total_jiwa" value="8.420" placeholder="Contoh: 8.420">
          </div>
          <div class="form-field">
            <label class="label">Total kepala keluarga</label>
            <input class="input" type="text" name="total_kk" value="2.386" placeholder="Contoh: 2.386">
          </div>
          <div class="form-field">
            <label class="label">Hektar luas desa</label>
            <input class="input" type="text" name="luas_desa" value="1.245" placeholder="Contoh: 1.245">
          </div>
          <div class="form-field">
            <label class="label">Total layanan publik</label>
            <input class="input" type="text" name="total_layanan" value="18" placeholder="Contoh: 18">
          </div>
          <div class="form-field">
            <label class="label">Total berapa dusun</label>
            <input class="input" type="text" name="total_dusun" value="4" placeholder="Contoh: 4">
          </div>
          <div class="form-field">
            <label class="label">Jumlah kelompok tani</label>
            <input class="input" type="text" name="total_kelompok_tani" value="12" placeholder="Contoh: 12">
          </div>
          <div class="form-field">
            <label class="label">Jumlah destinasi alam</label>
            <input class="input" type="text" name="total_destinasi_alam" value="3" placeholder="Contoh: 3">
          </div>
          <div class="form-field">
            <label class="label">Jumlah UMKM aktif</label>
            <input class="input" type="text" name="total_umkm_aktif" value="86" placeholder="Contoh: 86">
          </div>
        </div>
        <button class="btn mt-5" type="button">Simpan perubahan</button>
      </form>
    </div>
@endsection
