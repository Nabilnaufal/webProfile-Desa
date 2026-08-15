@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('active', 'dashboard')

@section('topbar')
    <header class="admin-topbar">
        <button class="admin-menu" aria-label="Buka sidebar">☰</button>
        <div class="actions flex items-center justify-between w-full">
            <span class="font-bold text-gray-700">Panel Administrasi Desa</span>
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-user-shield text-emerald-700"></i>
                <strong class="text-sm text-gray-800">Admin Desa</strong>
            </div>
        </div>
    </header>
@endsection

@section('content')
    <div
        class="section-header flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
        <div>
            <div class="kicker">Ringkasan</div>
            <h1>Selamat datang, Admin.</h1>
            <p class="mt-2.5">Berikut statistik pengunjung dan perkembangan konten {{ $appSettings->nama_desa }}.</p>
        </div>
        <a class="btn" href="{{ route('admin.news.form') }}">+ Tulis Berita</a>
    </div>

    {{-- STATISTIC WIDGET CARDS --}}
    <div class="grid grid-4 gap-4.5 min-w-0 max-[640px]:gap-3.5 grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4">
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Pesan Masuk Bulan ini</span>
            <strong>{{ number_format($totalPesanBulanIni, 0, ',', '.') }}</strong>
        </div>
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Pengunjung Bulan ini</span>
            <strong>{{ number_format($pengunjungBulanIni, 0, ',', '.') }}</strong>
        </div>
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Data Perangkat</span>
            <strong>{{ number_format($total_kabinet, 0, ',', '.') }}</strong>
        </div>
        <div class="card widget p-[clamp(24px,3vw,32px)] [&_strong]:block [&_strong]:text-(--primary) [&_strong]:text-4xl">
            <span class="meta">Total Berita</span>
            <strong>{{ number_format($total_berita, 0, ',', '.') }}</strong>
        </div>
    </div>

    {{-- CHART JS VISITOR ANALYTICS SECTION --}}
    <div class="grid grid-1 mt-5.5 gap-4.5 min-w-0">
        <div class="card card-body p-(--panel-padding)">
            <div class="section-header mb-4! flex items-center justify-between gap-6 max-[640px]:flex-col max-[640px]:items-start">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-emerald-600"></i>
                        Grafik Pengunjung Website
                    </h3>
                    <p class="text-sm text-gray-500">Statistik lalu lintas 14 hari terakhir (Unik Visitor vs Total Pageviews)</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="badge {{ $persentasePertumbuhan >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} text-xs px-3 py-1 rounded-full font-bold">
                        {{ $persentasePertumbuhan >= 0 ? '+' : '' }}{{ $persentasePertumbuhan }}% dibanding bulan lalu
                    </span>
                </div>
            </div>

            <div class="w-full h-[320px] relative mt-4">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div>

    {{-- RECENT NEWS TABLE --}}
    <div class="card card-body mt-5.5 p-(--panel-padding)">
        <div
            class="section-header mb-3.5! flex items-end justify-between gap-6 mb-8.5 max-[640px]:block max-[640px]:mb-6 [&_p]:max-w-[530px] [&_p]:text-[1.05rem] max-[640px]:[&_p]:text-[0.96rem] max-[640px]:[&_.btn]:mt-4.5">
            <div>
                <h3>Berita Terbaru</h3>
                <p>Publikasi yang baru diperbarui</p>
            </div>
            <a class="btn ghost" href="{{ route('admin.news') }}">Lihat semua</a>
        </div>
        <div class="table-wrap overflow-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berita_terbaru as $item)
                        <tr>
                            <td class="font-medium text-gray-900">{{ $item->judul }}</td>
                            <td><span class="badge">{{ $item->penulis }}</span></td>
                            <td class="text-sm text-gray-500">{{ $item->tanggal_publikasi }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-6 text-gray-400">Belum ada berita dipublikasikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- CDN Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('visitorChart');
            if (!ctx) return;

            const labels = {!! json_encode($chartLabels) !!};
            const visitorsData = {!! json_encode($chartVisitors) !!};
            const pageviewsData = {!! json_encode($chartPageviews) !!};

            // Canvas gradient background
            const chartCtx = ctx.getContext('2d');
            const gradientPrimary = chartCtx.createLinearGradient(0, 0, 0, 300);
            gradientPrimary.addColorStop(0, 'rgba(35, 107, 56, 0.35)');
            gradientPrimary.addColorStop(1, 'rgba(35, 107, 56, 0.0)');

            const gradientSecondary = chartCtx.createLinearGradient(0, 0, 0, 300);
            gradientSecondary.addColorStop(0, 'rgba(127, 165, 31, 0.25)');
            gradientSecondary.addColorStop(1, 'rgba(127, 165, 31, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Pengunjung Unik',
                            data: visitorsData,
                            borderColor: '#236b38', // Website primary green
                            backgroundColor: gradientPrimary,
                            borderWidth: 3,
                            fill: true,
                            tension: 0.38,
                            pointBackgroundColor: '#236b38',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Total Halaman Dilihat (Hits)',
                            data: pageviewsData,
                            borderColor: '#7fa51f', // Website secondary lime green
                            backgroundColor: gradientSecondary,
                            borderWidth: 2,
                            borderDash: [4, 4],
                            fill: true,
                            tension: 0.38,
                            pointBackgroundColor: '#7fa51f',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                font: {
                                    family: "'DM Sans', sans-serif",
                                    size: 12,
                                    weight: '600'
                                },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1f2d1f',
                            titleFont: { family: "'DM Sans', sans-serif", size: 13, weight: 'bold' },
                            bodyFont: { family: "'DM Sans', sans-serif", size: 12 },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: true
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { family: "'DM Sans', sans-serif", size: 11 },
                                color: '#64748b'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(35, 107, 56, 0.08)'
                            },
                            ticks: {
                                font: { family: "'DM Sans', sans-serif", size: 11 },
                                color: '#64748b',
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
