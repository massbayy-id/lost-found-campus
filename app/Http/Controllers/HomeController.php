<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $totalFound = Report::where('report_type', 'ditemukan')
            ->whereIn('status', [
                'diterima_sekuriti',
                'dipublikasikan',
                'menunggu_pengambilan'
            ])
            ->count();

        $totalLost = Report::where('report_type', 'hilang')
            ->count();

        // Menampilkan laporan kehilangan dan penemuan
        $recentReports = Report::with('category')
            ->where(function ($query) {
                $query->where('report_type', 'hilang')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('report_type', 'ditemukan')
                            ->where('status', 'dipublikasikan');
                    });
            })
            ->latest()
            ->take(6)
            ->get();

        $totalCategories = Category::count();

        return view('home', compact(
            'totalFound',
            'totalLost',
            'recentReports',
            'totalCategories'
        ));
    }
}
