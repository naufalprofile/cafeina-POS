<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Dasbor — Kafeina')</title>
    <meta name="description" content="Sistem Kasir dan Pengelolaan Kafeina.">

    <!-- 100% Bebas CDN & DNS: Font, CSS, dan Ikon Lokal -->
    <link rel="stylesheet" href="{{ asset('aset/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/atelier.css') }}">
</head>

<body>

    <div class="dasbor-shell">
        <!-- Sidebar Desktop -->
        <aside class="dasbor-sidebar d-none d-lg-flex p-3 no-print">
            <div>
                <!-- Identitas Kedai -->
                <div class="px-2 py-2 mb-4 border-bottom" style="border-color: rgba(245, 239, 230, 0.12) !important;">
                    <div class="font-serif fw-bold fs-5 text-white" style="letter-spacing: 0.06em;">KAFEINA
                    </div>
                    <span class="text-uppercase"
                        style="font-size: 0.62rem; letter-spacing: 0.14em; color: var(--accent-warm);">
                        {{ auth()->user()->isAdmin() ? 'Panel Administrator' : 'Terminal Kasir POS' }}
                    </span>
                </div>

                <!-- Navigasi Sidebar Sesuai Peran -->
                @include('layout.sidebar-nav')
            </div>

            <!-- Profil & Tombol Keluar Sidebar -->
            <div class="pt-3 border-top" style="border-color: rgba(245, 239, 230, 0.12) !important;">
                <div class="px-2 mb-2">
                    <div class="text-white fw-semibold text-truncate" style="font-size: 0.82rem;">
                        {{ auth()->user()->nama }}
                    </div>
                    <div class="text-truncate" style="font-size: 0.68rem; color: rgba(245, 239, 230, 0.6);">
                        {{ auth()->user()->email }}
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                        class="btn btn-sm btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2"
                        style="font-size: 0.74rem; border-color: rgba(245,239,230,0.25);">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>KELUAR SISTEM</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="dasbor-main">
            <!-- Topbar -->
            <header class="dasbor-topbar d-flex align-items-center justify-content-between gap-3 no-print">
                <div class="d-flex align-items-center gap-2">
                    <!-- Tombol Menu Mobile -->
                    <button class="btn btn-hamburger-atelier d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#sidebarMobile" aria-controls="sidebarMobile" aria-label="Buka Menu Dasbor">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <div>
                        <h5 class="font-serif fw-bold text-dark mb-0" style="font-size: 1.08rem;">
                            @yield('judul_halaman', 'Dasbor Sistem')
                        </h5>
                        <span class="text-muted d-none d-sm-inline" style="font-size: 0.72rem;">
                            @yield('subjudul_halaman', 'Operasional Kafeina')
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-nowrap">

                    <span class="badge bg-dark text-white px-2 py-1 text-uppercase"
                        style="font-size: 0.64rem; letter-spacing: 0.08em;">
                        {{ auth()->user()->peran }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="d-lg-none m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Keluar">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Konten -->
            <div class="p-3 p-md-4 flex-grow-1">
                @yield('konten')
            </div>
        </div>
    </div>

    <x-toast-notifikasi />
    <x-modal-konfirmasi-hapus />

    <!-- Offcanvas Sidebar Mobile -->
    <div class="offcanvas offcanvas-start no-print" tabindex="-1" id="sidebarMobile"
        style="background-color: var(--bg-dark); color: #f5efe6; width: 265px;">
        <div class="offcanvas-header border-bottom" style="border-color: rgba(245, 239, 230, 0.12) !important;">
            <div>
                <div class="font-serif fw-bold fs-5 text-white">KAFEINA</div>
                <span class="text-uppercase"
                    style="font-size: 0.62rem; letter-spacing: 0.14em; color: var(--accent-warm);">
                    {{ auth()->user()->isAdmin() ? 'Panel Administrator' : 'Terminal Kasir POS' }}
                </span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
            @include('layout.sidebar-nav')

            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>KELUAR SISTEM
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS & Utilitas Atelier Lokal -->
    <script src="{{ asset('aset/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('aset/js/atelier.js') }}"></script>
    @stack('skrip')
</body>

</html>