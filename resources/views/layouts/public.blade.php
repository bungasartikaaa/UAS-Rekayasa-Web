
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'NUVE AGENCY') | Campaign Fashion</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="fashion-home">

    
{{-- NAVBAR --}}
<nav class="fashion-navbar">

    <a href="{{ route('home') }}" class="fashion-logo">
        NUVE AGENCY
    </a>

    {{-- TOMBOL HAMBURGER --}}
    <button type="button" class="hamburger-menu" id="hamburgerMenu"
        aria-label="Buka menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
    </button>

    {{-- MENU --}}
    <div class="fashion-nav-links" id="fashionNavLinks">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('campaign') }}">Campaign Iklan</a>
        <a href="{{ route('profile') }}">Profil</a>
        <a href="{{ route('contact') }}">Contact</a>

        @if(Auth::check())
            <a href="{{ route('admin.dashboard') }}" class="admin-login">
                DASHBOARD ADMIN
            </a>
        @else
            <a href="{{ route('login') }}" class="admin-login">
                LOGIN ADMIN
            </a>
        @endif
    </div>

</nav>


    {{-- CONTENT --}}
    @yield('content')

    {{-- FOOTER --}}
    <footer class="fashion-footer">

        <div class="footer-content">

            <div class="footer-brand">
                <h2>NUVE AGENCY</h2>
                <p>
                    SISTEM MANAJEMEN CAMPAIGN IKLAN FASHION
                </p>
            </div>

            <div class="footer-contact">
                <h3>KERJA SAMA CAMPAIGN</h3>

                <p>
                    Tertarik bekerja sama?
                    Mari ciptakan campaign fashion yang menarik bersama kami.
                </p>

                <a href="mailto:collaboration@nuveagency.com">
                    HUBUNGI KAMI UNTUK KERJA SAMA →
                </a>
            </div>

        </div>

        <div class="footer-bottom">
            <small>
                © 2026 PROYEK NUVE AGENCY. HAK CIPTA DILINDUNGI.
                <br> Website ini dibuat sebagai proyek tugas perkuliahan
        Program Studi Sistem Informasi.</div>
            </small>
        </div>

    </footer>

</body>
</html>
