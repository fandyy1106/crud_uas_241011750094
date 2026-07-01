@extends('layouts.public')

@section('title', $campaign->nama_produk . ' - Detail Campaign')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Detail Campaign</span>
        <h1 class="fw-bold mt-3 mb-2">{{ $campaign->nama_produk }}</h1>
        <p class="mb-0 opacity-75">Informasi lengkap campaign berdasarkan kolom wajib UAS.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <a href="{{ route('campaigns') }}" class="btn btn-outline-secondary rounded-pill mb-4">← Kembali ke Campaign</a>

        <div class="detail-card">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    @if($campaign->gambar)
                        <img src="{{ asset('storage/' . $campaign->gambar) }}" class="detail-img" alt="{{ $campaign->nama_produk }}">
                    @else
                        <div class="empty-img large">Tidak ada gambar</div>
                    @endif
                </div>
                <div class="col-lg-7">
                    <span class="platform-badge">{{ $campaign->platform }}</span>
                    <h2 class="fw-bold mt-3">{{ $campaign->nama_produk }}</h2>

                    <div class="table-responsive mt-4">
                        <table class="table table-borderless detail-table">
                            <tr>
                                <th>ID Campaign</th>
                                <td>{{ $campaign->id_campaign }}</td>
                            </tr>
                            <tr>
                                <th>Nama Produk</th>
                                <td>{{ $campaign->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th>Platform</th>
                                <td>{{ $campaign->platform }}</td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td>{{ $campaign->durasi }}</td>
                            </tr>
                            <tr>
                                <th>Biaya</th>
                                <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>

                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4">Kelola Admin</a>
                </div>
            </div>
        </div>

        @if($relatedCampaigns->count() > 0)
            <div class="mt-5">
                <h3 class="section-title mb-4">Campaign Lain di {{ $campaign->platform }}</h3>
                <div class="row g-4">
                    @foreach($relatedCampaigns as $item)
                        <div class="col-md-4">
                            <div class="campaign-card card h-100">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}">
                                @endif
                                <div class="card-body">
                                    <h5 class="fw-bold">{{ $item->nama_produk }}</h5>
                                    <p class="text-muted small">Rp {{ number_format($item->biaya, 0, ',', '.') }}</p>
                                    <a href="{{ route('campaigns.show', $item->id_campaign) }}" class="btn btn-outline-primary rounded-pill w-100">Detail</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
