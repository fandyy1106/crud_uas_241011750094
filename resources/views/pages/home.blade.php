@extends('layouts.public')

@section('title', 'Home - AdVanta')

@section('content')
<section class="hero-section hero-clean">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow">AdVanta Campaign Center</span>
                <h1 class="hero-title mt-3">Platform Manajemen Campaign Iklan yang Rapi dan Visual</h1>
                <p class="hero-text">
                    AdVanta membantu menampilkan data campaign iklan produk secara menarik, lengkap dengan gambar, platform, durasi, biaya, dan halaman detail yang mudah dibaca pengunjung.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('campaigns') }}" class="btn btn-light btn-lg rounded-pill px-4">Lihat Campaign</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-showcase">
                    <div class="showcase-card main">
                        <span class="showcase-chip">Digital Ads</span>
                        <h3>Kelola Promosi Produk dalam Satu Tempat</h3>
                        <p>Data campaign disajikan melalui halaman publik, sedangkan pengelolaan data tetap berada di area admin.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <h2 class="section-title">Kenapa AdVanta?</h2>
                <p class="text-muted mb-0">
                    Website dibuat sebagai landing page sederhana yang langsung mengarahkan pengunjung ke halaman campaign. Bagian data campaign ditaruh di menu khusus agar halaman utama tetap bersih, ringan, dan nyaman dilihat.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="advantage-card">Visual produk lebih menarik dengan gambar campaign.</div>
                    </div>
                    <div class="col-md-6">
                        <div class="advantage-card">LLengkap dengan berbagai macam platform promosi</div>
                    </div>
                    <div class="col-md-6">
                        <div class="advantage-card">Harga terjangkau dan banyak pilihan paket.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container text-center">
        <h2 class="section-title mb-3">Mulai Lihat Campaign Produk</h2>
        <p class="text-muted mx-auto" style="max-width: 640px;">
            Jelajahi daftar campaign seperti Kopi Senja Premium, Skincare GlowUp, Sepatu UrbanStep, Minuman FreshPop, dan Kursus Desain Pro.
        </p>
        <a href="{{ route('campaigns') }}" class="btn btn-primary btn-lg rounded-pill px-5 mt-2">Lihat Campaign</a>
    </div>
</section>
@endsection
