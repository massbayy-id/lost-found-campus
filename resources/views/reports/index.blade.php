
@extends('layouts.app')

@section('title', 'Barang Ditemukan - Lost & Found Campus')

@section('content')

<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Barang Ditemukan</h2>
        <p class="text-secondary">
            Cari barang yang telah ditemukan di lingkungan kampus.
        </p>
    </div>

    <div class="stat-card mb-4">
        <form action="{{ route('reports.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Cari Barang
                    </label>

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Contoh: dompet, laptop, HP..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Kategori
                    </label>

                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn-main border-0 w-100">
                        Cari
                    </button>
                </div>

            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between mb-4">
        <h5 class="fw-bold">Hasil Pencarian</h5>

        <span class="text-secondary">
            {{ $reports->total() }} barang ditemukan
        </span>
    </div>

    <div class="row g-4">

        @forelse($reports as $report)

            <div class="col-md-6 col-lg-4">
                <div class="item-card">

                    @if($report->photo_path)
                        <img
                            src="{{ asset('storage/' . $report->photo_path) }}"
                            class="item-image"
                            alt="{{ $report->item_name }}">
                    @else
                        <div class="item-image d-flex justify-content-center align-items-center">
                            <span style="font-size:65px;">📦</span>
                        </div>
                    @endif

                    <div class="p-3">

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
                            📅 {{ $report->event_date->format('d-m-Y') }}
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
                    <div style="font-size:60px;">📭</div>

                    <h5 class="fw-bold mt-3">
                        Barang Tidak Ditemukan
                    </h5>

                    <p class="text-secondary">
                        Belum ada laporan barang yang sesuai pencarian.
                    </p>

                    <a href="{{ route('reports.index') }}" class="btn-main">
                        Tampilkan Semua
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>

</section>

@endsection
