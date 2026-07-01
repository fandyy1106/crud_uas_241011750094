@extends('layouts.public')

@section('title', 'Campaign - AdVanta')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Data Campaign Iklan</span>
        <h1 class="fw-bold mt-3 mb-2">Daftar Campaign Produk</h1>
        <p class="mb-0 opacity-75">Halaman ini memakai pencarian, filter platform, dan pagination agar perpindahan data lebih nyaman.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="filter-panel mb-4">
            <form action="{{ route('campaigns') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Cari Data</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari produk, platform, durasi, atau ID...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter Platform</label>
                    <select name="platform" class="form-select">
                        <option value="">Semua Platform</option>
                        @foreach($platforms as $item)
                            <option value="{{ $item }}" {{ $platform === $item ? 'selected' : '' }}>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary w-100 rounded-pill">Terapkan</button>
                    <a href="{{ route('campaigns') }}" class="btn btn-outline-secondary rounded-pill">Reset</a>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="section-title mb-1">Data Tersedia</h2>
                <p class="text-muted mb-0">Menampilkan {{ $campaigns->firstItem() ?? 0 }} sampai {{ $campaigns->lastItem() ?? 0 }} dari {{ $campaigns->total() }} data.</p>
            </div>
            <div class="small text-muted">
                Total semua campaign: {{ $totalCampaign }} • Total biaya: Rp {{ number_format($totalBiaya, 0, ',', '.') }}
            </div>
        </div>

        <div class="row g-4">
            @forelse($campaigns as $campaign)
                <div class="col-md-6 col-lg-4">
                    <div class="campaign-card card h-100">
                        @if($campaign->gambar)
                            <img src="{{ asset('storage/' . $campaign->gambar) }}" alt="{{ $campaign->nama_produk }}">
                        @else
                            <div class="empty-img">Tidak ada gambar</div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="platform-badge">{{ $campaign->platform }}</span>
                                <span class="small text-muted">{{ $campaign->id_campaign }}</span>
                            </div>
                            <h5 class="fw-bold">{{ $campaign->nama_produk }}</h5>
                            <p class="text-muted small mb-3">Durasi campaign {{ $campaign->durasi }} dengan biaya Rp {{ number_format($campaign->biaya, 0, ',', '.') }}.</p>
                            <div class="mt-auto d-grid gap-2">
                                <a href="{{ route('campaigns.show', $campaign->id_campaign) }}" class="btn btn-primary rounded-pill">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state text-center">
                        <h5 class="fw-bold">Data tidak ditemukan</h5>
                        <p class="text-muted mb-0">Coba ubah kata kunci atau filter platform.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $campaigns->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>
@endsection
