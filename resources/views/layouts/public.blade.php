<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AdVanta - Campaign Iklan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/public.css') }}" rel="stylesheet">
</head>
<body>
<nav class="public-navbar sticky-top">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
        <a href="{{ route('home') }}" class="brand-logo text-decoration-none">
            <span class="brand-mark">A</span>
            <span>AdVanta</span>
        </a>

        <button class="menu-toggle" type="button" onclick="document.getElementById('publicMenu').classList.toggle('show')">
            Menu
        </button>

        <div class="public-menu" id="publicMenu">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('campaigns') }}" class="{{ request()->routeIs('campaigns') || request()->routeIs('campaigns.show') ? 'active' : '' }}">Campaign</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            <a href="{{ route('login') }}" class="admin-pill">Login Admin</a>
        </div>
    </div>
</nav>

<main class="page-wrap">
    @yield('content')
</main>

<footer class="public-footer">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="mb-0">© {{ date('Y') }} AdVanta - Campaign Iklan</p>
        <p class="mb-0 small opacity-75">Smart Campaign Management • Digital Ads</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
