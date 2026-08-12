@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('active', 'dashboard')

@section('topbar')
    <header class="admin-topbar">
        <button class="admin-menu" aria-label="Buka sidebar">☰</button>
        <input class="input max-w-[320px]" placeholder="Cari menu atau data...">
        <div class="actions flex items-center gap-3">
            <strong>Admin Desa</strong>
        </div>
    </header>
@endsection

@section('content')
    <div
        class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
        <div>
            <div class="kicker">
                Ringkasan</div>
            <h1>Selamat pagi, Admin.</h1>
            <p class="mt-2.5">Berikut perkembangan konten Desa {{ $appSettings->nama_desa }}.</p>
        </div>
        <a class="btn" href="{{ route('admin.news.form') }}">+ Tulis Berita</a>
    </div>
    <div
        class="grid grid-4 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4">
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Halaman Profil</span>
            <strong>1</strong>
            <span class="badge">Aktif</span>
        </div>
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Data Perangkat</span>
            <strong>12</strong>
            <span class="badge">Terkurasi</span>
        </div>
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Pengunjung</span>
            <strong>12.480</strong>
            <span class="badge">+24% bulan ini</span>
        </div>
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Total Berita</span>
            <strong>38</strong>
            <span class="badge">+4 baru</span>
        </div>
    </div>
    <div class="grid grid-2 mt-5.5 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2">
        <div class="card card-body p-(--panel-padding)">
            <div
                class="section-header mb-4! flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
                <div>
                    <h3>Pengunjung website</h3>
                    <p>30 hari terakhir</p>
                </div>
                <span class="badge">+24,5%</span>
            </div>
            <div class="chart flex items-end gap-2.5 h-[220px] p-5 border border-(--line) rounded-[15px] bg-white/[0.045]">
                <span class="bar h-[28%]">
                </span>
                <span class="bar h-[42%]">
                </span>
                <span class="bar h-[36%]">
                </span>
                <span class="bar h-[64%]">
                </span>
                <span class="bar h-[52%]">
                </span>
                <span class="bar h-[78%]">
                </span>
                <span class="bar h-[88%]">
                </span>
                <span class="bar h-[70%]">
                </span>
            </div>
        </div>
        <div class="card card-body p-(--panel-padding)">
            <h3>Aktivitas terbaru</h3>
            <div class="activity mt-5.5 grid gap-[17px]">
                <div class="activity-item flex items-start gap-3">
                    <span class="dot">
                    </span>
                    <p>
                        <strong>Galeri Desa</strong>
                        menambahkan foto baru.
                        <br>
                        <span class="meta">12 menit lalu</span>
                    </p>
                </div>
                <div class="activity-item flex items-start gap-3">
                    <span class="dot">
                    </span>
                    <p>
                        <strong>Berita Desa</strong>
                        diperbarui oleh Admin.
                        <br>
                        <span class="meta">1 jam lalu</span>
                    </p>
                </div>
                <div class="activity-item flex items-start gap-3">
                    <span class="dot">
                    </span>
                    <p>
                        <strong>Profil Desa</strong>
                        memperbarui sambutan kepala desa.
                        <br>
                        <span class="meta">3 jam lalu</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-body mt-5.5 p-(--panel-padding)">
        <div
            class="section-header mb-3.5! flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
            <div>
                <h3>Berita terbaru</h3>
                <p>Publikasi yang baru diperbarui</p>
            </div>
            <a class="btn ghost" href="{{ route('admin.news') }}">Lihat semua</a>
        </div>
        <div class="table-wrap overflow-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Musyawarah Desa dorong ketahanan pangan</td>
                        <td>Pemerintahan</td>
                        <td>12 Jun 2024</td>
                        <td>
                            <span class="badge">Terbit</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Pasar Minggu hadirkan produk terbaik lokal</td>
                        <td>Kegiatan</td>
                        <td>08 Jun 2024</td>
                        <td>
                            <span class="badge">Terbit</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Pemuda Sukamaju belajar pemasaran digital</td>
                        <td>Warga</td>
                        <td>02 Jun 2024</td>
                        <td>
                            <span class="badge">Terbit</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
