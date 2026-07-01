@extends('layouts.admin')

@section('title', 'Data Campaign Iklan')

@section('content')
<div class="dashboard-hero p-4 p-lg-5 shadow-sm mb-4">
    <div class="row align-items-center g-4 position-relative">
        <div class="col-lg-7">
            <p class="text-uppercase fw-semibold mb-2" style="letter-spacing: 2px;">Dashboard Admin</p>
            <h1 class="fw-bold mb-2">Kelola Data Campaign Iklan</h1>
            <p class="lead mb-0">Tambah, ubah, hapus, dan cetak laporan PDF dari data campaign iklan sesuai ketentuan UAS.</p>
        </div>
        <div class="col-lg-5 text-lg-end">
            <a href="{{ route('admin.campaigns.create') }}" class="btn btn-light btn-lg px-4 me-2 mb-2">Tambah Data</a>
            <a href="{{ route('admin.campaigns.exportPdf') }}" class="btn btn-outline-light btn-lg px-4 mb-2">Export PDF</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card stat-box p-4 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">#</div>
                <div>
                    <p class="text-muted mb-1">Total Campaign</p>
                    <h3 class="fw-bold mb-0">{{ $totalCampaign }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-box p-4 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">P</div>
                <div>
                    <p class="text-muted mb-1">Platform</p>
                    <h3 class="fw-bold mb-0">{{ $totalPlatform }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-box p-4 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">Rp</div>
                <div>
                    <p class="text-muted mb-1">Total Biaya</p>
                    <h5 class="fw-bold mb-0">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card stat-box p-4 h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">Ø</div>
                <div>
                    <p class="text-muted mb-1">Rata-rata Biaya</p>
                    <h5 class="fw-bold mb-0">Rp {{ number_format($rataBiaya, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-1">Ringkasan Platform</h5>
                <p class="text-muted mb-0 small">Jumlah data dan akumulasi biaya campaign per platform.</p>
            </div>
            <div class="card-body px-4">
                @forelse($platformGroups as $platform => $data)
                    @php
                        $percent = $totalBiaya > 0 ? ($data['biaya'] / $totalBiaya) * 100 : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $platform }}</strong>
                            <span class="text-muted small">{{ $data['jumlah'] }} campaign • Rp {{ number_format($data['biaya'], 0, ',', '.') }}</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 99px;">
                            <div class="progress-bar" style="width: {{ $percent }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada data platform.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold">Campaign Terbesar</h5>
                @if($topCampaign)
                    <div class="mt-3">
                        @if($topCampaign->gambar)
                            <img src="{{ asset('storage/' . $topCampaign->gambar) }}" class="img-fluid rounded-4 mb-3" style="height: 180px; width: 100%; object-fit: cover;" alt="{{ $topCampaign->nama_produk }}">
                        @endif
                        <span class="badge text-bg-primary mb-2">{{ $topCampaign->platform }}</span>
                        <h4 class="fw-bold mb-1">{{ $topCampaign->nama_produk }}</h4>
                        <p class="text-muted mb-2">{{ $topCampaign->durasi }}</p>
                        <h5 class="fw-bold text-primary mb-0">Rp {{ number_format($topCampaign->biaya, 0, ',', '.') }}</h5>
                    </div>
                @else
                    <p class="text-muted mb-0 mt-3">Belum ada data.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-4 border-0">
        <div>
            <h4 class="mb-0 fw-bold">Data Campaign Iklan</h4>
            <small class="text-muted">Daftar seluruh campaign iklan produk</small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.campaigns.exportPdf') }}" class="btn btn-danger">
                Export PDF
            </a>
            <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary">
                Tambah Data
            </a>
        </div>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table id="dataTable" class="table table-bordered table-striped align-middle w-100">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>ID Campaign</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Platform</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($campaigns as $campaign)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $campaign->id_campaign }}</strong></td>
                            <td>
                                @if($campaign->gambar)
                                    <img src="{{ asset('storage/' . $campaign->gambar) }}" width="92" height="66" class="rounded shadow-sm" alt="{{ $campaign->nama_produk }}">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>{{ $campaign->nama_produk }}</td>
                            <td><span class="badge text-bg-primary">{{ $campaign->platform }}</span></td>
                            <td>{{ $campaign->durasi }}</td>
                            <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex gap-1 action-btns">
                                    <a href="{{ route('admin.campaigns.edit', $campaign->id_campaign) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.campaigns.destroy', $campaign->id_campaign) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
