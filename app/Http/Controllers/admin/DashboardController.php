<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\news;
use App\Models\Pemerintahan;
use App\Models\Visitor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $berita_terbaru = news::latest()->limit(5)->get();
        $total_berita = news::count();
        $total_kabinet = Pemerintahan::count();

        // Pesan Masuk bulan ini dari tabel contacts
        $totalPesanBulanIni = Contact::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // Total Pengunjung unik bulan ini
        $pengunjungBulanIni = Visitor::whereYear('visit_date', Carbon::now()->year)
            ->whereMonth('visit_date', Carbon::now()->month)
            ->count();

        // Total Halaman dilihat (hits) bulan ini
        $totalHitsBulanIni = Visitor::whereYear('visit_date', Carbon::now()->year)
            ->whereMonth('visit_date', Carbon::now()->month)
            ->sum('hits');

        // Data Grafik 14 Hari Terakhir (Dioptimalkan dalam 1 query tunggal)
        $startDate = Carbon::now()->subDays(13)->toDateString();
        $endDate = Carbon::now()->toDateString();

        $visitorStats = Visitor::whereBetween('visit_date', [$startDate, $endDate])
            ->selectRaw('visit_date, COUNT(*) as total_visitors, SUM(hits) as total_hits')
            ->groupBy('visit_date')
            ->get()
            ->keyBy('visit_date');

        $chartLabels = [];
        $chartVisitors = [];
        $chartPageviews = [];

        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->toDateString();

            $chartLabels[] = $date->translatedFormat('d M');

            $stat = $visitorStats->get($dateString);

            $chartVisitors[] = $stat ? (int) $stat->total_visitors : 0;
            $chartPageviews[] = $stat ? (int) $stat->total_hits : 0;
        }

        // Hitung persentase pertumbuhan dibanding bulan lalu
        $lastMonthVisitors = Visitor::whereYear('visit_date', Carbon::now()->subMonth()->year)
            ->whereMonth('visit_date', Carbon::now()->subMonth()->month)
            ->count();

        $persentasePertumbuhan = 0;
        if ($lastMonthVisitors > 0) {
            $persentasePertumbuhan = round((($pengunjungBulanIni - $lastMonthVisitors) / $lastMonthVisitors) * 100, 1);
        } else if ($pengunjungBulanIni > 0) {
            $persentasePertumbuhan = 100;
        }

        return view('admin.dashboard', compact(
            'berita_terbaru',
            'total_berita',
            'total_kabinet',
            'totalPesanBulanIni',
            'pengunjungBulanIni',
            'totalHitsBulanIni',
            'chartLabels',
            'chartVisitors',
            'chartPageviews',
            'persentasePertumbuhan'
        ));
    }
}
