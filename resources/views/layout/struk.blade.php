<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Struk Transaksi — Kafeina')</title>

    <!-- 100% Bebas CDN & DNS: Font, CSS, dan Ikon Lokal -->
    <link rel="stylesheet" href="{{ asset('aset/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/atelier.css') }}">

    <style>
        body {
            background-color: #ebe4d8;
            min-height: 100vh;
            padding: 1.5rem 1rem 2.5rem;
        }
        @media print {
            @page {
                size: 80mm auto;
                margin: 4mm;
            }
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                min-height: auto !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <x-toast-notifikasi />

    <div class="d-flex flex-column align-items-center justify-content-center">
        @yield('konten')
    </div>

    <script src="{{ asset('aset/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('aset/js/atelier.js') }}"></script>
</body>
</html>
