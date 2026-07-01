@extends('layouts.admin')

@section('title', 'Tambah Campaign Iklan')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-4 px-4 border-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h4 class="mb-1 fw-bold">Tambah Data Campaign</h4>
                        <small class="text-muted">Isi form berikut untuk menambahkan data campaign iklan.</small>
                    </div>
                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Data belum valid.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">ID Campaign</label>
                                    <input type="text" name="id_campaign" class="form-control" value="{{ old('id_campaign') }}" placeholder="Contoh: CMP005">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Platform</label>
                                    <select name="platform" class="form-select">
                                        <option value="">Pilih Platform</option>
                                        @foreach(['Instagram', 'TikTok', 'YouTube', 'Facebook', 'Google Ads', 'Twitter/X', 'LinkedIn'] as $platform)
                                            <option value="{{ $platform }}" {{ old('platform') == $platform ? 'selected' : '' }}>{{ $platform }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Nama Produk</label>
                                    <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}" placeholder="Contoh: Kopi Susu Premium">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Durasi</label>
                                    <input type="text" name="durasi" class="form-control" value="{{ old('durasi') }}" placeholder="Contoh: 30 Hari">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Biaya</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="biaya" class="form-control" value="{{ old('biaya') }}" placeholder="Contoh: 1500000">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Gambar</label>
                                    <input type="file" name="gambar" class="form-control" onchange="previewImage(this, 'imagePreview')">
                                    <small class="text-muted">Format: jpg, jpeg, png, webp. Maksimal 2 MB.</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold">Preview Gambar</label>
                            <div class="preview-box" id="imagePreview">
                                <div class="text-center text-muted p-3">
                                    <div class="fs-1">🖼️</div>
                                    <p class="mb-0 small">Preview gambar akan muncul di sini.</p>
                                </div>
                            </div>
                            <div class="alert alert-primary border-0 mt-3 mb-0 small">
                                Tips: gunakan gambar produk/campaign dengan rasio mendatar agar tampilan kartu lebih rapi.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary px-4">Simpan Data</button>
                        <button type="reset" class="btn btn-light border px-4">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
