<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ItemClaim;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ItemClaimController extends Controller
{
    // Mahasiswa mengajukan pengambilan barang
    public function store(Request $request, Report $report)
    {
        if (
            $report->report_type !== 'ditemukan' ||
            $report->status !== 'dipublikasikan'
        ) {
            return back()->with(
                'error',
                'Barang ini tidak tersedia untuk pengajuan pengambilan.'
            );
        }

        $validated = $request->validate([
            'claimant_name' => ['required', 'string', 'max:255'],
            'student_number' => ['nullable', 'string', 'max:50'],
            'verification_notes' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($validated, $report) {
            $statusLama = $report->status;

            ItemClaim::create([
                'report_id' => $report->id,
                'security_id' => null,
                'claimant_name' => $validated['claimant_name'],
                'student_number' => $validated['student_number'] ?? null,
                'verification_notes' => $validated['verification_notes'],
                'claim_status' => 'menunggu_verifikasi',
            ]);

            $report->update([
                'status' => 'menunggu_pengambilan',
            ]);

            StatusLog::create([
                'report_id' => $report->id,
                'changed_by' => null,
                'old_status' => $statusLama,
                'new_status' => 'menunggu_pengambilan',
                'notes' => 'Mahasiswa mengajukan pengambilan barang.',
            ]);
        });

        return redirect()
            ->route('reports.show', $report->id)
            ->with('success', 'Pengajuan berhasil dikirim. Silakan menunggu verifikasi petugas.');
    }

    // Petugas menyetujui pengajuan
    public function setujui(ItemClaim $claim)
    {
        if (
            $claim->claim_status !== 'menunggu_verifikasi' ||
            $claim->report->status !== 'menunggu_pengambilan'
        ) {
            return back()->with('error', 'Pengajuan ini tidak dapat disetujui.');
        }

        $claim->update([
            'claim_status' => 'disetujui',
            'security_id' => Auth::id(),
        ]);

        return back()->with('success', 'Pengajuan pengambilan berhasil disetujui.');
    }

    // Petugas menolak pengajuan
    public function tolak(ItemClaim $claim)
    {
        if (
            $claim->claim_status !== 'menunggu_verifikasi' ||
            $claim->report->status !== 'menunggu_pengambilan'
        ) {
            return back()->with('error', 'Pengajuan ini tidak dapat ditolak.');
        }

        DB::transaction(function () use ($claim) {
            $report = $claim->report;
            $statusLama = $report->status;

            $claim->update([
                'claim_status' => 'ditolak',
                'security_id' => Auth::id(),
            ]);

            $report->update([
                'status' => 'dipublikasikan',
            ]);

            StatusLog::create([
                'report_id' => $report->id,
                'changed_by' => Auth::id(),
                'old_status' => $statusLama,
                'new_status' => 'dipublikasikan',
                'notes' => 'Pengajuan pengambilan ditolak oleh petugas.',
            ]);
        });

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    // Petugas menyelesaikan penyerahan barang
    public function selesaikan(ItemClaim $claim)
    {
        if (
            $claim->claim_status !== 'disetujui' ||
            $claim->report->status !== 'menunggu_pengambilan'
        ) {
            return back()->with('error', 'Pengajuan ini belum dapat diselesaikan.');
        }

        DB::transaction(function () use ($claim) {
            $report = $claim->report;
            $statusLama = $report->status;

            $claim->update([
                'claim_status' => 'selesai',
                'security_id' => Auth::id(),
                'handed_over_at' => now(),
            ]);

            $report->update([
                'status' => 'sudah_diambil',
            ]);

            StatusLog::create([
                'report_id' => $report->id,
                'changed_by' => Auth::id(),
                'old_status' => $statusLama,
                'new_status' => 'sudah_diambil',
                'notes' => 'Barang telah diserahkan kepada pemilik.',
            ]);
        });

        return back()->with('success', 'Penyerahan barang berhasil diselesaikan.');
    }
}
