<!-- NAVBAR KAFEINA (Bersih, Rapi, Sejajar, Responsif) -->
<header class="sticky-top bg-white bg-opacity-95 border-bottom border-soft shadow-xs" style="backdrop-filter: blur(12px); z-index: 1020;">
    <div class="container py-3">
        <div class="d-flex align-items-center justify-content-between">
            
            <!-- Logo Identitas Kedai -->
            <a href="{{ url('/') }}" class="text-decoration-none text-dark d-flex align-items-center gap-2">
                <div class="d-flex flex-column">
                    <span class="font-serif fw-bold fs-4 tracking-subtle" style="letter-spacing: 0.08em; line-height: 1;">KAFEINA</span>
                    <span class="text-muted tracking-editorial" style="font-size: 0.62rem; margin-top: 3px;">KEDAI KOPI & KUDAPAN SPESIALITAS</span>
                </div>
            </a>

            <!-- Navigasi Desktop (Sejajar, Rapi, Tidak Bertumpuk) -->
            <nav class="d-none d-lg-flex align-items-center gap-1 gap-xl-2 flex-nowrap">
                <a href="#beranda" class="nav-link-atelier active">HOME</a>
                <a href="#pilar-rasa" class="nav-link-atelier">PILAR RASA</a>
                <a href="#katalog-menu" class="nav-link-atelier">KATALOG MENU</a>
                <a href="#filosofi" class="nav-link-atelier">FILOSOFI BIJI</a>
                <a href="#jam-operasional" class="nav-link-atelier">JAM OPERASIONAL</a>
            </nav>

            <!-- Tombol Aksi Kanan (Desktop: Login / Dasbor; Mobile: Hamburger) -->
            <div class="d-flex align-items-center gap-2 flex-nowrap">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dasbor') : route('kasir.dasbor') }}" class="btn-luxury-dark btn-luxury-sm">
                        <i class="bi bi-speedometer2"></i>
                        <span>DASBOR</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm px-2 py-1 border-soft text-dark" title="Keluar dari Akun">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-luxury-dark btn-luxury-sm">
                        <i class="bi bi-person"></i>
                        <span>LOGIN</span>
                    </a>
                @endauth

                <!-- Tombol Hamburger Mobile -->
                <button class="btn btn-hamburger-atelier d-lg-none" 
                        type="button" 
                        data-bs-toggle="offcanvas" 
                        data-bs-target="#menuNavigasiMobile" 
                        aria-controls="menuNavigasiMobile" 
                        aria-label="Buka Menu Navigasi">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </div>

        </div>
    </div>
</header>

<!-- DRAWER OFFCANVAS MOBILE (Sangat Responsif & Halus) -->
<div class="offcanvas offcanvas-end offcanvas-mobile-menu" tabindex="-1" id="menuNavigasiMobile" aria-labelledby="menuNavigasiMobileLabel">
    <div class="offcanvas-header border-bottom border-soft py-3 px-4">
        <div>
            <span class="font-serif fw-bold fs-5 text-dark d-block" style="letter-spacing: 0.08em;">KAFEINA</span>
            <span class="text-muted tracking-editorial" style="font-size: 0.62rem;">MENU NAVIGASI</span>
        </div>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-4 d-flex flex-column justify-content-between">
        <nav class="d-flex flex-column">
            <a href="#beranda" class="nav-link-mobile">
                <span>HOME</span>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="#pilar-rasa" class="nav-link-mobile">
                <span>PILAR RASA</span>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="#katalog-menu" class="nav-link-mobile">
                <span>KATALOG MENU</span>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="#filosofi" class="nav-link-mobile">
                <span>FILOSOFI BIJI</span>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="#jam-operasional" class="nav-link-mobile">
                <span>JAM OPERASIONAL</span>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>

            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dasbor') : route('kasir.dasbor') }}" class="nav-link-mobile text-dark fw-bold">
                    <span>DASBOR ({{ strtoupper(auth()->user()->peran) }})</span>
                    <i class="bi bi-speedometer2 text-dark small"></i>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn-luxury-dark w-100 justify-content-center bg-danger border-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>KELUAR</span>
                    </button>
                </form>
            @else
                <div class="mt-3 d-flex flex-column gap-2">
                    <a href="{{ route('login') }}" class="btn-luxury-dark w-100 justify-content-center">
                        <i class="bi bi-person"></i>
                        <span>MASUK (LOGIN)</span>
                    </a>
                    <a href="{{ route('daftar') }}" class="btn-luxury-outline w-100 justify-content-center">
                        <i class="bi bi-person-plus"></i>
                        <span>DAFTAR AKUN</span>
                    </a>
                </div>
            @endauth
        </nav>

        <div class="pt-4 border-top border-soft text-center text-muted small" style="font-size: 0.72rem;">
            &copy; {{ date('Y') }} Kafeina
        </div>
    </div>
</div>
