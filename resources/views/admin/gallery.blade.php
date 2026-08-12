@extends('layouts.admin')

@section('title', 'Galeri')
@section('active', 'gallery')

@section('topbar')
    @include('partials.admin-topbar-back', ['backUrl' => route('admin.dashboard'), 'backLabel' => '← Dashboard', 'title' => 'Galeri'])
@endsection

@section('content')
    <div class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
      <div>
        <div class="kicker">Media</div>
        <h1>Galeri foto</h1>
      </div>
      <a class="btn" href="{{ route('admin.gallery.form') }}">+ Upload foto</a>
    </div>

    <div class="card card-body p-(--panel-padding)">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        
        <!-- Foto 1 -->
        <figure class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
          <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=800&auto=format&fit=crop" 
                 alt="Panorama desa" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
              Panorama
            </span>
          </div>
          <figcaption class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="font-bold text-base text-[var(--ink)]">Panorama desa</h3>
              <p class="text-xs text-[var(--muted)] mt-1">Diunggah 12 Jun 2024</p>
            </div>
            <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
              <a href="{{ route('admin.gallery.form') }}" class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Edit
              </a>
              <button type="button" onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()" class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Hapus
              </button>
            </div>
          </figcaption>
        </figure>

        <!-- Foto 2 -->
        <figure class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
          <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1488459716781-31db52582fe9?q=80&w=800&auto=format&fit=crop" 
                 alt="Pasar warga" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
              UMKM
            </span>
          </div>
          <figcaption class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="font-bold text-base text-[var(--ink)]">Pasar warga</h3>
              <p class="text-xs text-[var(--muted)] mt-1">Diunggah 08 Jun 2024</p>
            </div>
            <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
              <a href="{{ route('admin.gallery.form') }}" class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Edit
              </a>
              <button type="button" onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()" class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Hapus
              </button>
            </div>
          </figcaption>
        </figure>

        <!-- Foto 3 -->
        <figure class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
          <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=800&auto=format&fit=crop" 
                 alt="Gotong royong" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
              Kegiatan
            </span>
          </div>
          <figcaption class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="font-bold text-base text-[var(--ink)]">Gotong royong</h3>
              <p class="text-xs text-[var(--muted)] mt-1">Diunggah 04 Jun 2024</p>
            </div>
            <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
              <a href="{{ route('admin.gallery.form') }}" class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Edit
              </a>
              <button type="button" onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()" class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Hapus
              </button>
            </div>
          </figcaption>
        </figure>

        <!-- Foto 4 -->
        <figure class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
          <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?q=80&w=800&auto=format&fit=crop" 
                 alt="Balai desa" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
              Fasilitas
            </span>
          </div>
          <figcaption class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="font-bold text-base text-[var(--ink)]">Balai desa</h3>
              <p class="text-xs text-[var(--muted)] mt-1">Diunggah 28 Mei 2024</p>
            </div>
            <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
              <a href="{{ route('admin.gallery.form') }}" class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Edit
              </a>
              <button type="button" onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()" class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Hapus
              </button>
            </div>
          </figcaption>
        </figure>

        <!-- Foto 5 -->
        <figure class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
          <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=800&auto=format&fit=crop" 
                 alt="Panen kopi" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
              UMKM
            </span>
          </div>
          <figcaption class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="font-bold text-base text-[var(--ink)]">Panen kopi</h3>
              <p class="text-xs text-[var(--muted)] mt-1">Diunggah 20 Mei 2024</p>
            </div>
            <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
              <a href="{{ route('admin.gallery.form') }}" class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Edit
              </a>
              <button type="button" onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()" class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Hapus
              </button>
            </div>
          </figcaption>
        </figure>

        <!-- Foto 6 -->
        <figure class="group border border-[var(--line)] rounded-2xl overflow-hidden bg-white hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
          <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=800&auto=format&fit=crop" 
                 alt="Kegiatan warga" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold px-2.5 py-1 rounded-full">
              Kegiatan
            </span>
          </div>
          <figcaption class="p-4 flex flex-col justify-between flex-grow">
            <div>
              <h3 class="font-bold text-base text-[var(--ink)]">Kegiatan warga</h3>
              <p class="text-xs text-[var(--muted)] mt-1">Diunggah 15 Mei 2024</p>
            </div>
            <div class="flex items-center justify-between mt-4 pt-3 border-t border-[var(--line)] text-xs">
              <a href="{{ route('admin.gallery.form') }}" class="font-semibold text-[var(--primary)] hover:underline flex items-center gap-1">
                <i class="fa-solid fa-pen-to-square"></i> Edit
              </a>
              <button type="button" onclick="if(confirm('Hapus foto ini?')) this.closest('figure').remove()" class="font-semibold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Hapus
              </button>
            </div>
          </figcaption>
        </figure>

      </div>
    </div>
@endsection
