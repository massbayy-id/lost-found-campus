
@extends('layouts.app')

@section('title', 'Edit Laporan Barang')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Edit Laporan Barang</h2>
            <p class="text-muted mb-0">
                Perbarui informasi laporan barang.
            </p>
        </div>

        <a href="{{ route('petugas.dashboard') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('petugas.barang.update', $report->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Jenis Laporan</label>
                    <input
                        type="text"
                        class="form-control"
                        value="{{ $report->report_type === 'hilang' ? 'Barang Hilang' : 'Barang Ditemukan' }}"
                        disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input
                        type="text"
                        name="item_name"
                        class="form-control"
                        value="{{ old('item_name', $report->item_name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id', $report->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Barang</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="4"
                        required>{{ old('description', $report->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Kejadian</label>
                    <input
                        type="text"
                        name="location"
                        class="form-control"
                        value="{{ old('location', $report->location) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kejadian</label>
                    <input
                        type="date"
                        name="event_date"
                        class="form-control"
                        value="{{ old('event_date', $report->event_date->format('Y-m-d')) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Barang Saat Ini</label>

                    @if($report->photo_path)
                        <div class="mb-2">
                            <img
                                src="{{ asset('storage/' . $report->photo_path) }}"
                                alt="Foto barang"
                                style="width:180px; height:140px; object-fit:cover;"
                                class="rounded">
                        </div>
                    @else
                        <p class="text-muted">Belum ada foto barang.</p>
                    @endif

                    <label class="form-label">Ganti Foto (Opsional)</label>
                    <input
                        type="file"
                        name="photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pelapor</label>
                    <input
                        type="text"
                        name="contact_name"
                        class="form-control"
                        value="{{ old('contact_name', $report->contact_name) }}"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Kontak Pelapor</label>
                    <input
                        type="text"
                        name="contact_info"
                        class="form-control"
                        value="{{ old('contact_info', $report->contact_info) }}"
                        required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('petugas.dashboard') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
