<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ItemReceipt;
use App\Models\StatusLog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PetugasReportController extends Controller
{
    // Menerima barang dari pelapor
    public function terima(Request $request, Report $report)
    {
        $request->validate([
            'storage_location' => ['required', 'string', 'max:255'],
            'receipt_notes' => ['nullable', 'string'],
        ]);

        if (
            $report->report_type !== 'ditemukan' ||
            $report->status !== 'menunggu_penyerahan'
        ) {
            return back()->with('error', 'Laporan ini tidak dapat diterima.');
        }

        DB::transaction(function () use ($request, $report) {
            $statusLama = $report->status;

            ItemReceipt::create([
                'report_id' => $report->id,
                'security_id' => Auth::id(),
                'received_at' => now(),
                'storage_location' => $request->storage_location,
                'receipt_notes' => $request->receipt_notes,
            ]);

            $report->update([
                'status' => 'diterima_sekuriti',
            ]);

            StatusLog::create([
                'report_id' => $report->id,
                'changed_by' => Auth::id(),
                'old_status' => $statusLama,
                'new_status' => 'diterima_sekuriti',
                'notes' => $request->receipt_notes,
            ]);
        });

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Barang berhasil diterima oleh sekuriti.');
    }

    // Mempublikasikan barang
    public function publikasikan(Report $report)
    {
        if (
            $report->report_type !== 'ditemukan' ||
            $report->status !== 'diterima_sekuriti'
        ) {
            return back()->with('error', 'Barang ini belum dapat dipublikasikan.');
        }

        DB::transaction(function () use ($report) {
            $statusLama = $report->status;

            $report->update([
                'status' => 'dipublikasikan',
            ]);

            StatusLog::create([
                'report_id' => $report->id,
                'changed_by' => Auth::id(),
                'old_status' => $statusLama,
                'new_status' => 'dipublikasikan',
                'notes' => 'Barang dipublikasikan oleh petugas.',
            ]);
        });

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Barang berhasil dipublikasikan.');
    }

    // Mengonfirmasi kecocokan barang hilang dan ditemukan
    public function konfirmasiCocok(Report $hilang, Report $ditemukan)
    {
        if (
            $hilang->report_type !== 'hilang' ||
            $ditemukan->report_type !== 'ditemukan'
        ) {
            return back()->with('error', 'Jenis laporan tidak sesuai.');
        }

        if (
            $hilang->status !== 'dipublikasikan' ||
            $ditemukan->status !== 'dipublikasikan'
        ) {
            return back()->with('error', 'Kedua laporan harus berstatus dipublikasikan.');
        }

        if ($hilang->category_id !== $ditemukan->category_id) {
            return back()->with('error', 'Kategori kedua laporan berbeda.');
        }

        try {
            DB::transaction(function () use ($hilang, $ditemukan) {
                $laporanHilang = Report::whereKey($hilang->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $laporanDitemukan = Report::whereKey($ditemukan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $laporanHilang->matched_report_id !== null ||
                    $laporanDitemukan->matched_report_id !== null
                ) {
                    throw new \RuntimeException(
                        'Salah satu laporan sudah memiliki pasangan.'
                    );
                }

                $laporanHilang->update([
                    'matched_report_id' => $laporanDitemukan->id,
                    'matched_at' => now(),
                ]);

                $laporanDitemukan->update([
                    'matched_report_id' => $laporanHilang->id,
                    'matched_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Kecocokan berhasil dikonfirmasi.');
    }

    // Membatalkan kecocokan dua laporan
    public function batalkanCocok(Report $hilang, Report $ditemukan)
    {
        if (
            $hilang->report_type !== 'hilang' ||
            $ditemukan->report_type !== 'ditemukan'
        ) {
            return back()->with('error', 'Jenis laporan tidak sesuai.');
        }

        DB::transaction(function () use ($hilang, $ditemukan) {
            $laporanHilang = Report::whereKey($hilang->id)
                ->lockForUpdate()
                ->firstOrFail();

            $laporanDitemukan = Report::whereKey($ditemukan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $laporanHilang->matched_report_id != $laporanDitemukan->id ||
                $laporanDitemukan->matched_report_id != $laporanHilang->id
            ) {
                abort(422, 'Kedua laporan tidak memiliki pasangan kecocokan.');
            }

            $laporanHilang->update([
                'matched_report_id' => null,
                'matched_at' => null,
            ]);

            $laporanDitemukan->update([
                'matched_report_id' => null,
                'matched_at' => null,
            ]);
        });

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Kecocokan berhasil dibatalkan.');
    }

    // Menampilkan halaman edit laporan
    public function edit(Report $report)
    {
        $categories = Category::orderBy('name')->get();

        return view('petugas.reports.edit', compact(
            'report',
            'categories'
        ));
    }

    // Memperbarui laporan
    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date', 'before_or_equal:today'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_info' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($report->photo_path) {
                Storage::disk('public')->delete($report->photo_path);
            }

            $validated['photo_path'] = $request->file('photo')
                ->store('reports', 'public');
        }

        unset($validated['photo']);

        $report->update($validated);

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    // Menghapus laporan
    public function destroy(Report $report)
    {
        DB::transaction(function () use ($report) {
            if ($report->photo_path) {
                Storage::disk('public')->delete($report->photo_path);
            }

            $report->delete();
        });

        return redirect()
            ->route('petugas.dashboard')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}
