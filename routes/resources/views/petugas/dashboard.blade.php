
@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard Petugas</h2>
            <p class="text-muted mb-0">
                Pengelolaan barang hilang dan ditemukan.
            </p>
        </div>

        <form action="{{ route('petugas.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger">
                Logout
            </button>
        </form>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-5">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Menunggu Penyerahan</p>
                    <h2 class="fw-bold">{{ $totalMenunggu }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Sudah Diterima</p>
                    <h2 class="fw-bold">{{ $totalDiterima }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Barang Dipublikasikan</p>
                    <h2 class="fw-bold">{{ $totalDipublikasikan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Sudah Diambil</p>
                    <h2 class="fw-bold">{{ $totalDiambil }}</h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Pencocokan Barang Hilang dan Ditemukan --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Pencocokan Barang Hilang</h5>
            <small class="text-muted">
                Rekomendasi barang ditemukan yang memiliki kategori dan nama serupa dengan laporan kehilangan.
            </small>
        </div>

        <div class="card-body">
            @forelse ($pencocokan as $pasangan)
                <div class="border rounded p-3 mb-3">

                    <div class="row g-3">

                        {{-- Barang Hilang --}}
                        <div class="col-md-6">
                            <span class="badge bg-danger mb-2">
                                Laporan Barang Hilang
                            </span>

                            <h6 class="fw-bold">
                                {{ $pasangan['hilang']->item_name }}
                            </h6>

                            <p class="mb-1">
                                <strong>Kategori:</strong>
                                {{ $pasangan['hilang']->category->name ?? '-' }}
                            </p>

                            <p class="mb-1">
                                <strong>Lokasi:</strong>
                                {{ $pasangan['hilang']->location }}
                            </p>

                            <p class="mb-1">
                                <strong>Tanggal:</strong>
                                {{ $pasangan['hilang']->event_date->format('d-m-Y') }}
                            </p>

                            <p class="text-muted mb-0">
                                {{ $pasangan['hilang']->description }}
                            </p>
                        </div>

                        {{-- Barang Ditemukan --}}
                        <div class="col-md-6">
                            <span class="badge bg-success mb-2">
                                Laporan Barang Ditemukan
                            </span>

                            <h6 class="fw-bold">
                                {{ $pasangan['ditemukan']->item_name }}
                            </h6>

                            <p class="mb-1">
                                <strong>Kategori:</strong>
                                {{ $pasangan['ditemukan']->category->name ?? '-' }}
                            </p>

                            <p class="mb-1">
                                <strong>Lokasi:</strong>
                                {{ $pasangan['ditemukan']->location }}
                            </p>

                            <p class="mb-1">
                                <strong>Tanggal:</strong>
                                {{ $pasangan['ditemukan']->event_date->format('d-m-Y') }}
                            </p>

                            <p class="text-muted mb-0">
                                {{ $pasangan['ditemukan']->description }}
                            </p>

                            <p class="mt-2 mb-0">
                                <strong>Status:</strong>
                                {{ str_replace('_', ' ', ucfirst($pasangan['ditemukan']->status)) }}
                            </p>
                        </div>

                    </div>

                    {{-- Persentase Kemiripan --}}
                    <div class="mb-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Persentase Kemiripan Nama</strong>

                            <span class="badge bg-primary fs-6">
                                {{ $pasangan['persentase'] }}%
                            </span>
                        </div>

                        <div class="progress" style="height: 12px;">
                            <div
                                class="progress-bar bg-success"
                                role="progressbar"
                                style="width: {{ $pasangan['persentase'] }}%;"
                                aria-valuenow="{{ $pasangan['persentase'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>

                        <small class="text-muted">
                            Nilai ini menunjukkan kemiripan nama, bukan kepastian bahwa barang tersebut sama.
                        </small>
                    </div>

                    <hr>

                    {{-- Verifikasi Petugas --}}
                    <div class="alert alert-warning">
                        <strong>Perlu Verifikasi Petugas</strong>
                        <br>
                        Sistem menemukan kemungkinan kecocokan.
                        Periksa ciri-ciri dan informasi barang sebelum
                        menyimpulkan bahwa kedua laporan merupakan barang yang sama.
                    </div>

                    {{-- Tombol Konfirmasi --}}
                    @if ($pasangan['ditemukan']->status === 'dipublikasikan')
                        <form
                            action="{{ route('petugas.pencocokan.konfirmasi', [
                                'hilang' => $pasangan['hilang']->id,
                                'ditemukan' => $pasangan['ditemukan']->id
                            ]) }}"
                            method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-success"
                                onclick="return confirm('Apakah Anda yakin kedua laporan ini merupakan barang yang sama?')">

                                <i class="bi bi-check-circle"></i>
                                Konfirmasi Cocok
                            </button>

                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">
                            Barang ditemukan harus dipublikasikan terlebih dahulu sebelum kecocokan dapat dikonfirmasi.
                        </div>
                    @endif

                </div>

            @empty
                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Belum ditemukan laporan yang memiliki kemungkinan kecocokan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Kecocokan yang Sudah Dikonfirmasi --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Kecocokan Terkonfirmasi</h5>
            <small class="text-muted">
                Pasangan laporan yang sudah dikonfirmasi oleh petugas.
            </small>
        </div>

        <div class="card-body">

            @forelse ($kecocokanTerkonfirmasi as $pasangan)

                @if ($pasangan->matchedReport)

                    <div class="border rounded p-3 mb-3">

                        <div class="row g-3">

                            {{-- Barang Hilang --}}
                            <div class="col-md-6">
                                <span class="badge bg-danger mb-2">
                                    Barang Hilang
                                </span>

                                <h6 class="fw-bold">
                                    {{ $pasangan->item_name }}
                                </h6>

                                <p class="mb-1">
                                    <strong>Kategori:</strong>
                                    {{ $pasangan->category->name ?? '-' }}
                                </p>

                                <p class="mb-1">
                                    <strong>Lokasi:</strong>
                                    {{ $pasangan->location }}
                                </p>

                                <p class="mb-1">
                                    <strong>Pelapor:</strong>
                                    {{ $pasangan->contact_name ?? '-' }}
                                </p>

                                <p class="mb-1">
                                    <strong>Kontak:</strong>
                                    {{ $pasangan->contact_info ?? '-' }}
                                </p>
                            </div>

                            {{-- Barang Ditemukan --}}
                            <div class="col-md-6">
                                <span class="badge bg-success mb-2">
                                    Barang Ditemukan
                                </span>

                                <h6 class="fw-bold">
                                    {{ $pasangan->matchedReport->item_name }}
                                </h6>

                                <p class="mb-1">
                                    <strong>Kategori:</strong>
                                    {{ $pasangan->matchedReport->category->name ?? '-' }}
                                </p>

                                <p class="mb-1">
                                    <strong>Lokasi:</strong>
                                    {{ $pasangan->matchedReport->location }}
                                </p>

                                <p class="mb-1">
                                    <strong>Status:</strong>
                                    {{ str_replace('_', ' ', ucfirst($pasangan->matchedReport->status)) }}
                                </p>
                            </div>

                        </div>

                        <hr>

                        <div class="alert alert-success mb-3">
                            <strong>Kecocokan sudah dikonfirmasi.</strong>
                            <br>
                            Kedua laporan sudah terhubung.
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            {{-- Tombol WhatsApp --}}
                            @if ($pasangan->contact_info)

                                @php
                                    $nomorWhatsApp = preg_replace(
                                        '/\D+/',
                                        '',
                                        $pasangan->contact_info
                                    );

                                    if (str_starts_with($nomorWhatsApp, '0')) {
                                        $nomorWhatsApp = '62' . substr($nomorWhatsApp, 1);
                                    }

                                    $pesanWhatsApp = "Halo {$pasangan->contact_name}, kami dari petugas Lost & Found Campus. Laporan barang hilang Anda ({$pasangan->item_name}) memiliki kemungkinan pasangan dengan barang yang ditemukan di kampus. Silakan datang ke bagian sekuriti untuk verifikasi kepemilikan dan pengambilan barang.";
                                @endphp

                                @if ($nomorWhatsApp)
                                    <a
                                        href="https://wa.me/{{ $nomorWhatsApp }}?text={{ rawurlencode($pesanWhatsApp) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-success">

                                        <i class="bi bi-whatsapp"></i>
                                        Hubungi Mahasiswa via WhatsApp
                                    </a>
                                @else
                                    <button class="btn btn-secondary" disabled>
                                        Nomor WhatsApp Tidak Valid
                                    </button>
                                @endif

                            @else
                                <button class="btn btn-secondary" disabled>
                                    Kontak Tidak Tersedia
                                </button>
                            @endif

                            {{-- Tombol Batalkan Kecocokan --}}
                            <form
                                action="{{ route('petugas.pencocokan.batalkan', [
                                    'hilang' => $pasangan->id,
                                    'ditemukan' => $pasangan->matched_report_id
                                ]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin membatalkan kecocokan kedua laporan ini?')">

                                @csrf

                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-x-circle"></i>
                                    Batalkan Kecocokan
                                </button>

                            </form>

                        </div>

                    </div>

                @endif

            @empty
                <div class="text-center py-4">
                    <p class="text-muted mb-0">
                        Belum ada kecocokan yang dikonfirmasi.
                    </p>
                </div>
            @endforelse

        </div>
    </div>

    {{-- Barang Menunggu Penyerahan --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Laporan Barang Ditemukan</h5>
            <small class="text-muted">
                Barang yang belum diterima oleh sekuriti.
            </small>
        </div>

        <div class="card-body">

            @forelse ($reports as $report)

                <div class="border rounded p-3 mb-3">

                    <h5 class="fw-bold">
                        {{ $report->item_name }}
                    </h5>

                    <p class="mb-1">
                        <strong>Lokasi:</strong>
                        {{ $report->location }}
                    </p>

                    <p class="mb-1">
                        <strong>Tanggal:</strong>
                        {{ $report->event_date->format('d-m-Y') }}
                    </p>

                    <p class="mb-3">
                        {{ $report->description }}
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-3">

                        <a
                            href="{{ route('petugas.barang.edit', $report->id) }}"
                            class="btn btn-warning">
                            Edit
                        </a>

                        <form
                            action="{{ route('petugas.barang.destroy', $report->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus laporan ini? Data yang dihapus tidak dapat dikembalikan.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>

                        </form>

                    </div>

                    <form
                        action="{{ route('petugas.barang.terima', $report->id) }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Lokasi Penyimpanan
                            </label>

                            <input
                                type="text"
                                name="storage_location"
                                class="form-control"
                                placeholder="Contoh: Lemari penyimpanan A"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Catatan Penerimaan
                            </label>

                            <textarea
                                name="receipt_notes"
                                class="form-control"
                                rows="2"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Terima Barang
                        </button>

                    </form>

                </div>

            @empty
                <p class="text-muted mb-0">
                    Belum ada laporan barang yang menunggu penyerahan.
                </p>
            @endforelse

        </div>
    </div>

    {{-- Barang Siap Dipublikasikan --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Barang Siap Dipublikasikan</h5>
            <small class="text-muted">
                Barang yang sudah diterima dan disimpan oleh sekuriti.
            </small>
        </div>

        <div class="card-body">

            @forelse ($reportsDiterima as $report)

                <div class="border rounded p-3 mb-3">

                    <h5 class="fw-bold">
                        {{ $report->item_name }}
                    </h5>

                    <p class="mb-1">
                        <strong>Lokasi Ditemukan:</strong>
                        {{ $report->location }}
                    </p>

                    <p class="mb-1">
                        <strong>Tanggal:</strong>
                        {{ $report->event_date->format('d-m-Y') }}
                    </p>

                    <p class="mb-3">
                        {{ $report->description }}
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-3">

                        <a
                            href="{{ route('petugas.barang.edit', $report->id) }}"
                            class="btn btn-warning">
                            Edit
                        </a>

                        <form
                            action="{{ route('petugas.barang.destroy', $report->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus laporan ini? Data yang dihapus tidak dapat dikembalikan.')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>

                        </form>

                    </div>

                    <form
                        action="{{ route('petugas.barang.publikasikan', $report->id) }}"
                        method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-success"
                            onclick="return confirm('Publikasikan barang ini?')">

                            Publikasikan Barang

                        </button>

                    </form>

                </div>

            @empty
                <p class="text-muted mb-0">
                    Belum ada barang yang siap dipublikasikan.
                </p>
            @endforelse

        </div>
    </div>

    {{-- Pengajuan Pengambilan Barang --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Pengajuan Pengambilan Barang
            </h5>

            <small class="text-muted">
                Daftar mahasiswa yang mengajukan klaim barang.
            </small>
        </div>

        <div class="card-body">

            @forelse ($claims as $claim)

                <div class="border rounded p-3 mb-3">

                    <h5 class="fw-bold">
                        {{ $claim->report->item_name ?? 'Barang tidak ditemukan' }}
                    </h5>

                    <p class="mb-1">
                        <strong>Nama mahasiswa:</strong>
                        {{ $claim->claimant_name }}
                    </p>

                    <p class="mb-1">
                        <strong>NIM:</strong>
                        {{ $claim->student_number ?? '-' }}
                    </p>

                    <p class="mb-1">
                        <strong>Keterangan kepemilikan:</strong>
                    </p>

                    <p class="text-secondary">
                        {{ $claim->verification_notes }}
                    </p>

                    @if ($claim->claim_status === 'menunggu_verifikasi')

                        <span class="badge bg-warning text-dark mb-3">
                            Menunggu Verifikasi
                        </span>

                        <div class="d-flex flex-wrap gap-2">

                            <form
                                action="{{ route('petugas.klaim.setujui', $claim->id) }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                    onclick="return confirm('Setujui pengajuan ini?')">

                                    Setujui

                                </button>

                            </form>

                            <form
                                action="{{ route('petugas.klaim.tolak', $claim->id) }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                    onclick="return confirm('Tolak pengajuan ini?')">

                                    Tolak

                                </button>

                            </form>

                        </div>

                    @elseif ($claim->claim_status === 'disetujui')

                        <span class="badge bg-success mb-3">
                            Pengajuan Disetujui
                        </span>

                        <p class="text-muted">
                            Pengajuan sudah disetujui. Silakan lakukan
                            verifikasi akhir dan serahkan barang kepada pemilik.
                        </p>

                        <form
                            action="{{ route('petugas.klaim.selesaikan', $claim->id) }}"
                            method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Pastikan barang sudah diserahkan. Selesaikan proses ini?')">

                                Selesaikan Penyerahan

                            </button>

                        </form>

                    @endif

                </div>

            @empty
                <p class="text-muted mb-0">
                    Belum ada pengajuan pengambilan barang.
                </p>
            @endforelse

        </div>
    </div>

</div>
@endsection
