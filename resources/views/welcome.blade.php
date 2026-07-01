@extends('layouts.public')

@section('title', 'Home - AdVanta')

@section('content')
<section class="hero-section hero-clean">
    <div class="container position-relative text-center">
        <span class="eyebrow">AdVanta Campaign Center</span>
        <h1 class="hero-title mx-auto mt-3">Platform Manajemen Campaign Iklan yang Rapi dan Visual</h1>
        <p class="hero-text mx-auto">
            Jelajahi data campaign iklan produk melalui halaman publik yang informatif dan mudah digunakan.
        </p>
        <a href="{{ route('campaigns') }}" class="btn btn-light btn-lg rounded-pill px-4 mt-3">Lihat Campaign</a>
    </div>
</section>
@endsection
