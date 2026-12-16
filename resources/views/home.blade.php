
@extends('layouts.app')

@section('title', 'Beranda - Lost & Found Campus')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-light text-primary mb-3 p-2">
                    LOST & FOUND CAMPUS
                </span>

                <h1>
                    Kehilangan Barang?
                    <br>
                    Temukan Kembali Di Sini.
                </h1>

                <p class="mt-3 mb-4 text-white-50 fs-5">
                    Platform informasi barang hilang dan ditemukan
                    di lingkungan UIN Raden Fatah Palembang.
                </p>

                <a href="{{ route('reports.index') }}"
                   class="btn btn-light text-primary fw-bold px-4 py-3">
                    Cari Barang Sekarang
                </a>

                <div class="mt-3 d-flex flex-wrap gap-2">
                    <a href="{{ route('reports.create', 'hilang') }}"
                       class="btn btn-warning fw-bold px-4 py-3">
                        Laporkan Barang Hilang
                    </a>

                    <a href="{{ route('reports.create', 'ditemukan') }}"
                       class="btn btn-outline-light fw-bold px-4 py-3">
                        Laporkan Barang Ditemukan
                    </a>
                </div>
            </div>

            <div class="col-lg-4 text-center mt-5 mt-lg-0">
                <div style="font-size:120px;">🔎</div>
                <h4 class="fw-bold">Lost & Found</h4>
                <p class="text-white-50">
                    Satu tempat untuk menemukan barangmu.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="container" style="margin-top:-35px; position:relative;">
    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-2">Barang Ditemukan</p>
                <h2 class="fw-bold text-primary">{{ $totalFound }}</h2>
                <small class="text-secondary">
                    Barang terdata dan diterima sekuriti
                </small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-2">Laporan Kehilangan</p>
                <h2 class="fw-bold text-danger">{{ $totalLost }}</h2>
                <small class="text-secondary">
                    Total laporan barang hilang
                </small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <p class="text-secondary mb-2">Kategori Barang</p>
                <h2 class="fw-bold text-success">{{ $totalCategories }}</h2>
                <small class="text-secondary">
                    Kategori yang tersedia
                </small>
            </div>
        </div>

    </div>
</section>

{{-- LAPORAN TERBARU --}}
<section class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title">Laporan Terbaru</h2>
            <p class="text-secondary mb-0">
                Informasi barang hilang dan barang ditemukan di kampus.
            </p>
        </div>

        <a href="{{ route('reports.index') }}" class="btn-main">
            Lihat Semua
        </a>
    </div>

    <div class="row g-4">

        @forelse($recentReports as $report)

            <div class="col-md-6 col-lg-4">
                <div class="item-card h-100">

                    {{-- FOTO BARANG --}}
                    @if($report->photo_path)
                        <img src="{{ asset('storage/' . $report->photo_path) }}"
                             class="item-image"
                             alt="{{ $report->item_name }}">
                    @else
                        <div class="item-image d-flex align-items-center justify-content-center"
                             style="background:#e9eef7;">
                            <span style="font-size:65px;">📦</span>
                        </div>
                    @endif

                    <div class="p-3">

                        {{-- JENIS LAPORAN --}}
                        @if($report->report_type === 'hilang')
                            <span class="badge bg-danger-subtle text-danger">
                                Barang Hilang
                            </span>
                        @else
                            <span class="badge bg-success-subtle text-success">
                                Barang Ditemukan
                            </span>
                        @endif

                        <span class="badge bg-primary-subtle text-primary">
                            {{ $report->category->name ?? 'Umum' }}
                        </span>

                        <h5 class="fw-bold mt-3">
                            {{ $report->item_name }}
                        </h5>

                        <p class="text-secondary small mb-2">
                            📍 {{ $report->location }}
                        </p>

                        <p class="text-secondary small">
                            Tanggal:
                            {{ \Carbon\Carbon::parse($report->event_date)->format('d-m-Y') }}
                        </p>

                        <a href="{{ route('reports.show', $report->id) }}"
                           class="btn-main w-100 text-center">
                            Lihat Detail
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="stat-card text-center py-5">
                    <div style="font-size:55px;">📦</div>
                    <h5 class="fw-bold mt-3">
                        Belum Ada Laporan
                    </h5>
                    <p class="text-secondary mb-0">
                        Laporan barang hilang dan ditemukan akan muncul di sini.
                    </p>
                </div>
            </div>

        @endforelse

    </div>
</section>

{{-- PANDUAN --}}
<section class="container py-5" id="panduan">

    <div class="text-center mb-5">
        <h2 class="section-title">Bagaimana Cara Kerjanya?</h2>
        <p class="text-secondary">
            Proses pelaporan dan pengambilan barang.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="stat-card text-center">
                <div style="font-size:45px;">📝</div>
                <h5 class="fw-bold mt-3">1. Buat Laporan</h5>
                <p class="text-secondary">
                    Mahasiswa mengisi laporan barang hilang atau ditemukan.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card text-center">
                <div style="font-size:45px;">🔍</div>
                <h5 class="fw-bold mt-3">2. Verifikasi Sekuriti</h5>
                <p class="text-secondary">
                    Petugas memeriksa dan mencatat barang yang diserahkan.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card text-center">
                <div style="font-size:45px;">📦</div>
                <h5 class="fw-bold mt-3">3. Ambil Barang</h5>
                <p class="text-secondary">
                    Pemilik mendatangi pos sekuriti untuk verifikasi dan pengambilan.
                </p>
            </div>
        </div>

    </div>
</section>

@endsection
