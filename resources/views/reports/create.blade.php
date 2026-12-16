@extends('layouts.app')

@section('title', 'Formulir Laporan - Lost & Found Campus')

@section('content')

<section class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <a href="{{ route('home') }}"
                   class="text-decoration-none text-primary">
                    ← Kembali ke Beranda
                </a>

                <h2 class="fw-bold mt-3">
                    {{ $type === 'hilang' ? 'Laporkan Barang Hilang' : 'Laporkan Barang Ditemukan' }}
                </h2>

                <p class="text-secondary">
                    Isi informasi berikut dengan benar agar petugas
                    dapat memproses laporan kamu.
                </p>
            </div>

            <div class="stat-card">

                <form action="{{ route('reports.store', $type) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali formulir:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h5 class="fw-bold mb-4">Informasi Barang</h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Barang *
                        </label>

                        <input type="text"
                               name="item_name"
                               class="form-control"
                               value="{{ old('item_name') }}"
                               placeholder="Contoh: Dompet hitam"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Kategori Barang *
                        </label>

                        <select name="category_id"
                                class="form-select"
                                required>

                            <option value="">Pilih Kategori</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @if($categories->isEmpty())
                            <small class="text-danger">
                                Kategori belum tersedia. Hubungi administrator.
                            </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Deskripsi dan Ciri-ciri Barang *
                        </label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Jelaskan warna, merek, ciri khusus, dan informasi lainnya..."
                                  required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Lokasi {{ $type === 'hilang' ? 'Kehilangan' : 'Penemuan' }} *
                        </label>

                        <input type="text"
                               name="location"
                               class="form-control"
                               value="{{ old('location') }}"
                               placeholder="Contoh: Gedung Fakultas Syariah"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Kejadian *
                        </label>

                        <input type="date"
                               name="event_date"
                               class="form-control"
                               value="{{ old('event_date') }}"
                               max="{{ date('Y-m-d') }}"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Foto Barang
                        </label>

                        <input type="file"
                               name="photo"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="text-secondary">
                            Format JPG, PNG, WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                    <hr>

                    <h5 class="fw-bold mb-4">Informasi Pelapor</h5>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Pelapor *
                        </label>

                        <input type="text"
                               name="contact_name"
                               class="form-control"
                               value="{{ old('contact_name') }}"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Nomor WhatsApp / Kontak *
                        </label>

                        <input type="text"
                               name="contact_info"
                               class="form-control"
                               value="{{ old('contact_info') }}"
                               placeholder="Contoh: 08xxxxxxxxxx"
                               required>
                    </div>

                    <div class="alert alert-info">
                        <small>
                            Pastikan informasi yang kamu masukkan benar.
                            Data kontak digunakan petugas untuk keperluan
                            tindak lanjut laporan.
                        </small>
                    </div>

                    <button type="submit"
                            class="btn-main border-0 w-100">
                        Kirim Laporan
                    </button>

                </form>

            </div>

        </div>
    </div>

</section>

@endsection
