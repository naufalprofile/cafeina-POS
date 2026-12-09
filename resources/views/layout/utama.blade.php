<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Kafeina — Kedai Kopi Spesialitas, Minuman & Kudapan')</title>
    <meta name="description" content="Katalog menu resmi Kafeina. Menyajikan kopi arabika pilihan Nusantara, minuman segar, dan aneka kudapan hangat.">

    <!-- 100% Bebas CDN & DNS: Font, CSS, dan Ikon Lokal -->
    <link rel="stylesheet" href="{{ asset('aset/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/atelier.css') }}">
</head>
<body>

    <x-toast-notifikasi />

    <!-- Navigasi Utama -->
    @include('layout.navigasi')

    <!-- Konten Halaman -->
    <main>
        @yield('konten')
    </main>

    <!-- Kaki / Footer -->
    @include('layout.kaki')

    <!-- Bootstrap 5.3.3 JS & Utilitas Lokal -->
    <script src="{{ asset('aset/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('aset/js/atelier.js') }}"></script>

    <!-- Skrip Responsif: Filter Kategori & Scroll Halus Mobile Drawer -->
    <script>
        // Filter Kategori Tanpa Reload
        function filterKategori(kategori, btn) {
            document.querySelectorAll('.nav-pill-filter').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const cards = document.querySelectorAll('.menu-item-card');
            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (kategori === 'all' || cardCat === kategori) {
                    card.style.display = 'block';
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.transition = 'opacity 0.25s ease';
                        card.style.opacity = '1';
                    }, 20);
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Penanganan Klik Navigasi Mobile (Menutup Drawer & Scroll Tepat ke Target)
        document.addEventListener('DOMContentLoaded', function () {
            const mobileLinks = document.querySelectorAll('.nav-link-mobile');
            mobileLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (href && href.startsWith('#')) {
                        e.preventDefault();
                        const offcanvasEl = document.getElementById('menuNavigasiMobile');
                        const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
                        
                        offcanvasInstance.hide();

                        // Tunggu transisi penutupan drawer, lalu scroll dengan halus
                        setTimeout(() => {
                            const target = document.querySelector(href);
                            if (target) {
                                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        }, 280);
                    }
                });
            });
        });
    </script>
</body>
</html>
