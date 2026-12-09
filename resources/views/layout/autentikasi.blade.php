<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Autentikasi — Kafeina')</title>
    <meta name="description" content="Portal autentikasi resmi Kafeina.">

    <!-- 100% Bebas CDN & DNS: Font, CSS, dan Ikon Lokal -->
    <link rel="stylesheet" href="{{ asset('aset/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/atelier.css') }}">
</head>
<body>

    <x-toast-notifikasi />

    <div class="auth-wrapper">
        <!-- Tautan Kembali ke Beranda -->
        <div class="mb-2 text-center">
            <a href="{{ url('/') }}" class="text-decoration-none d-inline-flex align-items-center gap-1 link-atelier" style="font-size: 0.75rem;">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Beranda Menu</span>
            </a>
        </div>

        <!-- Kartu Autentikasi Ramping & Ringkas -->
        <div class="auth-card">
            <div class="text-center mb-3">
                <span class="badge-editorial badge-dark-pill mb-1" style="font-size: 0.58rem;">
                    @yield('lencana_portal', 'SISTEM KASIR POS')
                </span>
                <h1 class="font-serif fw-bold text-dark fs-4 mb-1" style="letter-spacing: 0.04em;">
                    KAFEINA
                </h1>
                <p class="text-muted mb-0" style="font-size: 0.74rem; line-height: 1.35;">
                    @yield('keterangan_halaman', 'Silakan isi formulir di bawah ini untuk melanjutkan.')
                </p>
            </div>

            @yield('konten')
        </div>

        <div class="mt-2 text-center text-muted" style="font-size: 0.68rem;">
            &copy; {{ date('Y') }} Kafeina
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS & Utilitas Atelier Lokal -->
    <script src="{{ asset('aset/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('aset/js/atelier.js') }}"></script>

    @stack('skrip')
</body>
</html>
