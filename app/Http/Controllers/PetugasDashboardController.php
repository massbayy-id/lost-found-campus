<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ItemClaim;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $totalMenunggu = Report::where('report_type', 'ditemukan')
            ->where('status', 'menunggu_penyerahan')
            ->count();

        $totalDiterima = Report::where('report_type', 'ditemukan')
            ->where('status', 'diterima_sekuriti')
            ->count();

        $totalDipublikasikan = Report::where('report_type', 'ditemukan')
            ->whereIn('status', ['dipublikasikan', 'menunggu_pengambilan'])
            ->count();

        $totalDiambil = Report::where('report_type', 'ditemukan')
            ->where('status', 'sudah_diambil')
            ->count();

        $reports = Report::where('report_type', 'ditemukan')
            ->where('status', 'menunggu_penyerahan')
            ->latest()
            ->get();

        $reportsDiterima = Report::where('report_type', 'ditemukan')
            ->where('status', 'diterima_sekuriti')
            ->latest()
            ->get();

        $claims = ItemClaim::with('report')
            ->whereIn('claim_status', [
                'menunggu_verifikasi',
                'disetujui'
            ])
            ->latest()
            ->get();

        // Laporan barang hilang yang belum memiliki pasangan
        $laporanHilang = Report::with('category')
            ->where('report_type', 'hilang')
            ->where('status', 'dipublikasikan')
            ->whereNull('matched_report_id')
            ->latest()
            ->get();

        // Barang ditemukan yang sudah diterima atau dipublikasikan
        // dan belum memiliki pasangan
        $laporanDitemukan = Report::with('category')
            ->where('report_type', 'ditemukan')
            ->whereIn('status', [
                'diterima_sekuriti',
                'dipublikasikan',
                'menunggu_pengambilan'
            ])
            ->whereNull('matched_report_id')
            ->latest()
            ->get();

        // Proses pencocokan otomatis
        $pencocokan = [];

        foreach ($laporanHilang as $hilang) {
            foreach ($laporanDitemukan as $ditemukan) {

                // Kategori harus sama
                if (
                    $hilang->category_id === null ||
                    $hilang->category_id != $ditemukan->category_id
                ) {
                    continue;
                }

                // Normalisasi nama barang
                $namaHilang = $this->normalisasiNama(
                    $hilang->item_name
                );

                $namaDitemukan = $this->normalisasiNama(
                    $ditemukan->item_name
                );

                // Hitung kemiripan nama
                similar_text(
                    $namaHilang,
                    $namaDitemukan,
                    $persentase
                );

                // Cocok jika nama mengandung satu sama lain
                // atau kemiripan minimal 55%
                $namaCocok =
                    str_contains($namaHilang, $namaDitemukan) ||
                    str_contains($namaDitemukan, $namaHilang) ||
                    $persentase >= 55;

                if ($namaCocok) {
                    $pencocokan[] = [
                        'hilang' => $hilang,
                        'ditemukan' => $ditemukan,
                        'persentase' => round($persentase, 1),
                    ];
                }
            }
        }

        // Laporan yang sudah dikonfirmasi kecocokannya
        $kecocokanTerkonfirmasi = Report::with([
            'category',
            'matchedReport.category'
        ])
            ->where('report_type', 'hilang')
            ->whereNotNull('matched_report_id')
            ->latest('matched_at')
            ->get();

        return view('petugas.dashboard', compact(
            'totalMenunggu',
            'totalDiterima',
            'totalDipublikasikan',
            'totalDiambil',
            'reports',
            'reportsDiterima',
            'claims',
            'pencocokan',
            'kecocokanTerkonfirmasi'
        ));
    }

    // Membersihkan nama barang sebelum dibandingkan
    private function normalisasiNama(string $nama): string
    {
        $nama = strtolower(trim($nama));

        $nama = preg_replace('/[^a-z0-9\s]/', ' ', $nama);

        $nama = preg_replace('/\s+/', ' ', $nama);

        return trim($nama);
    }
}
