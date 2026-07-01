@extends('layouts.public')

@section('title', 'About - AdVanta')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Tentang Aplikasi</span>
        <h1 class="fw-bold mt-3 mb-2">AdVanta</h1>
        <p class="mb-0 opacity-75">Sistem informasi manajemen campaign iklan untuk promosi produk digital.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="about-card">
                    <h2 class="section-title">Konsep Platform</h2>
                    <p class="text-muted mt-3">
                        AdVanta adalah aplikasi untuk mencatat, menampilkan, mengelola, dan mencetak laporan data campaign iklan produk. Kemudahan dalam mengelola iklan dengan biaya yang terjangkau dan visual yang sangat epic.
                    </p>
                    
                </div>
            </div>
            <div class="col-lg-6">
                <div class="compliance-card">
                    <h4 class="fw-bold mb-4">Keunggulan AdVanta</h4>
                    <div class="row g-3">
                        @foreach([
                            'Data campaign tersusun rapi dan mudah dikelola',
                            'Gambar produk membuat promosi lebih visual',
                            'Pencarian dan filter platform memudahkan pengunjung',
                            'Halaman detail membantu informasi lebih lengkap',
                            'Admin dapat mengelola data melalui dashboard',
                            'Laporan campaign dapat dicetak menjadi PDF',
                            'Tampilan responsif untuk laptop dan perangkat mobile',
                            'Cocok untuk berbagai jenis promosi produk'
                        ] as $item)
                            <div class="col-md-6">
                                <div class="check-item">✓ {{ $item }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

      
        </div>
    </div>
</section>
@endsection
