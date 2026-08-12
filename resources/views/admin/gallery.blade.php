@extends('layouts.admin')

@section('title', 'Galeri')
@section('active', 'gallery')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Galeri'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-[34px] max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-[18px]">
      <div>
        <div class="kicker">
          Media</div>
        <h1>Galeri foto</h1>
      </div>
      <a class="btn" href="{{ route('admin.gallery.form') }}">+ Upload foto</a>
    </div>
    <div class="card card-body p-[var(--panel-padding)]">
      <div class="gallery">
        <figure>
          <img src="https://placehold.co/600x520/c9e4cc/1b4332?text=Sawah" alt="Sawah">
          <figcaption>
            Panorama desa
            <br>
            <a href="{{ route('admin.gallery.form') }}">Edit</a>
            ·<a href="#">Hapus</a>
          </figcaption>
        </figure>
        <figure>
          <img src="https://placehold.co/600x660/e9d6c5/1b4332?text=Pasar" alt="Pasar">
          <figcaption>
            Pasar warga
            <br>
            <a href="{{ route('admin.gallery.form') }}">Edit</a>
            ·<a href="#">Hapus</a>
          </figcaption>
        </figure>
        <figure>
          <img src="https://placehold.co/600x480/dde7c7/1b4332?text=Gotong+Royong" alt="Gotong royong">
          <figcaption>
            Gotong royong
            <br>
            <a href="{{ route('admin.gallery.form') }}">Edit</a>
            ·<a href="#">Hapus</a>
          </figcaption>
        </figure>
      </div>
    </div>
@endsection
