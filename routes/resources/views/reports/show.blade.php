
@extends('layouts.app')

@section('title', 'Detail Barang - Lost & Found Campus')

@section('content')

<section class="container py-5">

    <a href="{{ route('reports.index') }}"
       class="text-decoration-none text-primary fw-semibold">
        ← Kembali ke Daftar Barang
    </a>

    <div class="row g-4 mt-2">

        <div class="col-lg-6">

            @if($report->photo_path)
                <img
                    src="{{ asset('storage/' . $report->photo_path) }}"
                    class="w-100 rounded-4"
                    style="height:400px; object-fit:cover;"
                    alt="{{ $report->item_name }}">
            @else
                <div class="stat-card d-flex justify-content-center align-items-center"
                     style="height:400px;">
                    <span style="font-size:100px;">📦</span>
                </div>
            @endif

        </div>

        <div class="col-lg-6">

            <span class="badge bg-primary-subtle text-primary mb-3">
                {{ $report->category->name ?? 'Umum' }}
            </span>

            <h2 class="fw-bold mb-3">
                {{ $report->item_name }}
            </h2>

            <p class="text-secondary">
                {{ $report->description }}
            </p>

            <div class="stat-card mt-4">

                <p class="mb-3">
                    <strong>Lokasi:</strong><br>
                    {{ $report->location }}
                </p>

                <p class="mb-3">
                    <strong>Tanggal kejadian:</strong><br>
                    {{ $report->event_date->format('d F Y') }}
                </p>

                <p class="mb-3">
                    <strong>Status:</strong><br>
                    <span class="badge bg-success">
                        {{ str_replace('_', ' ', ucfirst($report->status)) }}
                    </span>
                </p>

                <p class="mb-0">
                    <strong>Nama pelapor:</strong><br>
                    {{ $report->contact_name }}
                </p>

            </div>

            @if($report->report_type === 'ditemukan')

                {{-- Form Pengajuan Pengambilan --}}
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-2">
                            Ajukan Pengambilan Barang
                        </h5>

                        <p class="text-muted small">
                            Isi identitas untuk mengajukan pengambilan.
                            Petugas akan memeriksa klaim sebelum barang diserahkan.
                        </p>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('claims.store', $report->id) }}"
                              method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="claimant_name"
                                    class="form-control"
                                    value="{{ old('claimant_name') }}"
                                    placeholder="Masukkan nama lengkap"
                                    maxlength="255"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Nomor Induk Mahasiswa (NIM)
                                </label>

                                <input
                                    type="text"
                                    name="student_number"
                                    class="form-control"
                                    value="{{ old('student_number') }}"
                                    placeholder="Masukkan NIM">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Keterangan Kepemilikan
                                </label>

                                <textarea
                                    name="verification_notes"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Jelaskan ciri-ciri barang yang membuktikan bahwa barang tersebut milik Anda."
                                    required>{{ old('verification_notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Kirim Pengajuan
                            </button>

                        </form>

                    </div>
                </div>

            @endif

        </div>

    </div>

</section>

@endsection
