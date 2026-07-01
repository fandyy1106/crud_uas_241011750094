@extends('layouts.public')

@section('title', 'Contact - AdVanta')

@section('content')
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Contact</span>
        <h1 class="fw-bold mt-3 mb-2">Hubungi Admin</h1>
        <p class="mb-0 opacity-75">Kontak admin AdVanta untuk informasi campaign dan pengelolaan data.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-5">
                <div class="contact-card h-100">
                    <h3 class="section-title mb-3">Kontak Admin</h3>
                    <p class="text-muted">Gunakan kontak berikut untuk menghubungi admin pengelola campaign AdVanta.</p>

                    <div class="contact-info-list mt-4">
                        <div class="contact-info-item">
                            <span>No Admin</span>
                            <strong>0812-3456-7890</strong>
                        </div>
                        <div class="contact-info-item">
                            <span>Email Admin</span>
                            <strong>fandy@advanta.id</strong>
                        </div>
                        <div class="contact-info-item">
                            <span>Jam Layanan</span>
                            <strong>Senin - Jumat, 08.00 - 17.00</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-card">
                    @if(session('success'))
                        <div class="alert alert-success rounded-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pesan</label>
                            <textarea name="pesan" rows="5" class="form-control" placeholder="Tulis pesan..."></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary rounded-pill px-4">Kirim Pesan</button>
                        </div>
                    </form>

                    <hr class="my-4">
                    <div class="row g-3">
                        <div class="col-md-4"><div class="info-box"><strong>Aplikasi</strong><br>AdVanta</div></div>
                        <div class="col-md-4"><div class="info-box"><strong>Kategori</strong><br>Campaign Iklan</div></div>
                        <div class="col-md-4"><div class="info-box"><strong>Admin</strong><br>Marketing</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
