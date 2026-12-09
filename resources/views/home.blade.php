@extends('layout.utama')

@section('judul', 'Kafeina — Kedai Kopi Spesialitas, Minuman & Kudapan')

@section('konten')
    <!-- 1. HERO SECTION -->
    <section id="beranda" class="py-5 py-lg-6 position-relative border-bottom border-soft" style="background: radial-gradient(circle at 80% 20%, rgba(245, 239, 230, 0.7) 0%, rgba(250, 247, 242, 1) 70%);">
        <div class="container py-3">
            <div class="row align-items-center gy-5">
                <!-- Teks Editorial Kiri -->
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 bg-white border border-soft rounded-pill">
                            <span class="pulse-dot"></span>
                            <span class="tracking-editorial text-muted fw-semibold" style="font-size: 0.68rem;">KEDAI KOPI & KUDAPAN NUSANTARA</span>
                        </div>

                        <h1 class="font-serif display-4 fw-normal text-dark lh-1 mb-4" style="letter-spacing: -0.02em;">
                            Perpaduan Kopi Nusantara Pilihan & Sajian Kudapan Istimewa.
                        </h1>

                        <p class="text-muted fs-6 lh-base mb-4 pe-lg-4" style="color: #6c635b;">
                            Dedikasi cita rasa dari biji kopi arabika pilihan Nusantara, racikan minuman segar artisanal, dan aneka kudapan hangat yang dibuat setiap hari untuk menemani waktu santai Anda.
                        </p>

                        <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                            <a href="#katalog-menu" class="btn-luxury-dark">
                                <span>JELAJAHI MENU KEDAI</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#filosofi" class="btn-luxury-outline">
                                <span>FILOSOFI KAMI</span>
                            </a>
                        </div>

                        <!-- Lencana Mutu -->
                        <div class="pt-3 border-top border-soft d-flex flex-wrap gap-4 text-muted tracking-editorial" style="font-size: 0.7rem;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-dark fw-bold"></i>
                                <span>Biji Sangrai Segar</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-dark fw-bold"></i>
                                <span>Pajak Otomatis 10%</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-dark fw-bold"></i>
                                <span>Bahan 100% Halal</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Komposisi Gambar Kanan -->
                <div class="col-lg-6">
                    <div class="position-relative ps-lg-4">
                        <div class="card-atelier shadow-elevated p-2 bg-white position-relative" style="border-radius: 8px;">
                            <div class="position-relative overflow-hidden rounded" style="height: 380px;">
                                <img src="{{ asset('aset/gambar/hero-kopi.jpg') }}" 
                                     alt="Seduhan Kopi Nusantara" 
                                     class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge-editorial badge-dark-pill">RACIKAN KHAS KEDAI</span>
                                </div>
                            </div>

                            <!-- Kartu Informasi Melayang Statis -->
                            <div class="card-atelier position-absolute bottom-0 end-0 m-4 p-3 bg-white shadow-elevated border border-soft d-none d-sm-block" style="width: 250px; border-radius: 6px;">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge-editorial badge-soft-pill">FAVORIT KEDAI</span>
                                    <div class="text-warning small" style="font-size: 0.75rem;">
                                        <i class="bi bi-star-fill"></i> 4.95
                                    </div>
                                </div>
                                <h6 class="font-serif fw-bold mb-1" style="font-size: 1rem;">Kopi Susu Gula Aren</h6>
                                <p class="text-muted mb-2" style="font-size: 0.72rem; line-height: 1.3;">Espresso arabika, susu segar & gula aren murni organik.</p>
                                <div class="d-flex align-items-center justify-content-end pt-2 border-top border-soft">
                                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold" style="font-size: 0.68rem;">Tersedia di Kasir</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Baris Statistik Kedai -->
            <div class="row text-center mt-5 pt-4 border-top border-soft gy-4">
                <div class="col-6 col-md-3">
                    <div class="display-6 font-serif fw-semibold text-dark mb-1">100%</div>
                    <div class="text-muted tracking-editorial" style="font-size: 0.68rem;">Biji Asli Nusantara</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="display-6 font-serif fw-semibold text-dark mb-1">30</div>
                    <div class="text-muted tracking-editorial" style="font-size: 0.68rem;">Pilihan Racikan Menu</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="display-6 font-serif fw-semibold text-dark mb-1">10%</div>
                    <div class="text-muted tracking-editorial" style="font-size: 0.68rem;">Tarif Pajak Tetap</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="display-6 font-serif fw-semibold text-dark mb-1">4.95</div>
                    <div class="text-muted tracking-editorial" style="font-size: 0.68rem;">Rating Kepuasan Pelanggan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. TIGA PILAR CITA RASA (Dibersihkan Tanpa Daftar Harga di Bawah) -->
    <section id="pilar-rasa" class="py-5 py-lg-6 border-bottom border-soft bg-white">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5">
                <div>
                    <span class="tracking-editorial text-muted fw-bold d-block mb-2" style="font-size: 0.7rem;">KATEGORI & FILOSOFI RASA</span>
                    <h2 class="font-serif display-5 fw-normal text-dark mb-0">Tiga Pilar Cita Rasa Kafeina</h2>
                </div>
                <p class="text-muted mb-0 mt-3 mt-md-0 col-md-4" style="font-size: 0.85rem; line-height: 1.5;">
                    Tiga kelompok menu utama yang diracik dengan standar mutu tinggi untuk menghadirkan kelezatan autentik di setiap cangkir dan hidangan.
                </p>
            </div>

            <div class="row g-4">
                <!-- Pilar 1: Kopi -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-atelier h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-image-wrap mb-4 rounded" style="height: 220px;">
                                <img src="{{ asset('aset/gambar/pilar-kopi.jpg') }}" 
                                     alt="Kopi Spesialitas" 
                                     class="w-100 h-100 object-fit-cover">
                            </div>
                            <span class="badge-editorial badge-soft-pill mb-2">PILAR I • KOPI SPESIALITAS</span>
                            <h4 class="font-serif fw-bold text-dark mb-2">Kopi Spesialitas Nusantara</h4>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Ekstraksi presisi biji kopi arabika single-origin Nusantara dengan karakter rasa manis seimbang dan aftertaste karamel alami.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pilar 2: Non-Kopi -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-atelier h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-image-wrap mb-4 rounded" style="height: 220px;">
                                <img src="{{ asset('aset/gambar/pilar-non-kopi.jpg') }}" 
                                     alt="Minuman Segar & Elixir" 
                                     class="w-100 h-100 object-fit-cover">
                            </div>
                            <span class="badge-editorial badge-soft-pill mb-2">PILAR II • MINUMAN SEGAR</span>
                            <h4 class="font-serif fw-bold text-dark mb-2">Minuman Segar & Cokelat</h4>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Paduan matcha seremonial, cokelat murni artisan Nusantara, serta racikan teh lemon segar yang menyegarkan dahaga.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Pilar 3: Kudapan & Makanan -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-atelier h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="card-image-wrap mb-4 rounded" style="height: 220px;">
                                <img src="{{ asset('aset/gambar/pilar-makanan.jpg') }}" 
                                     alt="Kudapan & Makanan" 
                                     class="w-100 h-100 object-fit-cover">
                            </div>
                            <span class="badge-editorial badge-soft-pill mb-2">PILAR III • KUDAPAN & MAKANAN</span>
                            <h4 class="font-serif fw-bold text-dark mb-2">Kudapan & Hidangan Gurih</h4>
                            <p class="text-muted small mb-0" style="line-height: 1.6;">
                                Croissant mentega renyah isi cokelat lumer, kentang goreng gurih beraroma truffle, dan roti bakar istimewa teman ngopi Anda.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. KATALOG MENU (30 Produk: 10 Kopi, 10 Non-Kopi, 10 Makanan) -->
    <section id="katalog-menu" class="py-5 py-lg-6 border-bottom border-soft" style="background-color: var(--bg-body);">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4">
                <div>
                    <span class="tracking-editorial text-muted fw-bold d-block mb-2" style="font-size: 0.7rem;">KATALOG SAJIAN KEDAI</span>
                    <h2 class="font-serif display-5 fw-normal text-dark mb-0">Menu Pilihan Kafeina</h2>
                </div>
                <p class="text-muted mb-0 mt-2 mt-md-0 col-md-5" style="font-size: 0.85rem; line-height: 1.5;">
                    Daftar lengkap 30 sajian kopi, minuman segar, dan makanan pendamping yang terdaftar pada sistem basis data kedai.
                </p>
            </div>

            <!-- Tab Filter Kategori Ringan -->
            <div class="d-flex flex-wrap align-items-center gap-1 mb-5 p-2 bg-white rounded border border-soft shadow-xs">
                <button type="button" class="nav-pill-filter active" onclick="filterKategori('all', this)">
                    SEMUA MENU ({{ $produk->count() }})
                </button>
                @foreach($kategori as $kat)
                    <button type="button" class="nav-pill-filter" onclick="filterKategori('{{ $kat->nama_kategori }}', this)">
                        {{ strtoupper($kat->nama_kategori) }} ({{ $kat->produk_count }})
                    </button>
                @endforeach
            </div>

            <!-- Grid Kartu Menu -->
            <div class="row g-4" id="daftarMenuContainer">
                @php
                    // Pemetaan Foto Lokal Terstruktur per Folder (Bahasa Indonesia)
                    $petaGambar = [
                        // Kategori Kopi (aset/gambar/kopi/)
                        'Kopi Susu Gula Aren' => 'aset/gambar/kopi/kopi-susu-gula-aren.jpg',
                        'Americano Spesialitas' => 'aset/gambar/kopi/americano-spesialitas.jpg',
                        'Smoked Vanilla Cortado' => 'aset/gambar/kopi/smoked-vanilla-cortado.jpg',
                        'Cold Brew Reserve' => 'aset/gambar/kopi/cold-brew-reserve.jpg',
                        'Espresso Single Origin' => 'aset/gambar/kopi/espresso-single-origin.jpg',
                        'Caramel Macchiato' => 'aset/gambar/kopi/caramel-macchiato.jpg',
                        'Cafe Latte Klasik' => 'aset/gambar/kopi/cafe-latte-klasik.jpg',
                        'Cappuccino Tradisional' => 'aset/gambar/kopi/cappuccino-tradisional.jpg',
                        'Manual Brew V60' => 'aset/gambar/kopi/manual-brew-v60.jpg',
                        'Affogato Vanilla' => 'aset/gambar/kopi/affogato-vanilla.jpg',

                        // Kategori Non-Kopi (aset/gambar/non-kopi/)
                        'Ceremonial Matcha Latte' => 'aset/gambar/non-kopi/ceremonial-matcha-latte.jpg',
                        'Artisan Hot Cacao Elixir' => 'aset/gambar/non-kopi/artisan-hot-cacao-elixir.jpg',
                        'Sparkling Lemon Herbs Tea' => 'aset/gambar/non-kopi/sparkling-lemon-herbs-tea.jpg',
                        'Earl Grey Milk Tea' => 'aset/gambar/non-kopi/earl-grey-milk-tea.jpg',
                        'Strawberry Hibiscus Tea' => 'aset/gambar/non-kopi/strawberry-hibiscus-tea.jpg',
                        'Hojicha Roasted Latte' => 'aset/gambar/non-kopi/hojicha-roasted-latte.jpg',
                        'Taro Velvet Cream' => 'aset/gambar/non-kopi/taro-velvet-cream.jpg',
                        'Red Velvet Frappe' => 'aset/gambar/non-kopi/red-velvet-frappe.jpg',
                        'Chamomile Honey Tea' => 'aset/gambar/non-kopi/chamomile-honey-tea.jpg',
                        'Fresh Lychee Sparkler' => 'aset/gambar/non-kopi/fresh-lychee-sparkler.jpg',

                        // Kategori Makanan (aset/gambar/makanan/)
                        'Croissant Butter Cokelat' => 'aset/gambar/makanan/croissant-butter-cokelat.jpg',
                        'Wagyu Truffle Toastie' => 'aset/gambar/makanan/wagyu-truffle-toastie.jpg',
                        'Crispy Truffle Fries' => 'aset/gambar/makanan/crispy-truffle-fries.jpg',
                        'Roti Bakar Coklat Keju' => 'aset/gambar/makanan/roti-bakar-coklat-keju.jpg',
                        'Pain Au Chocolat' => 'aset/gambar/makanan/pain-au-chocolat.jpg',
                        'Beef Puff Pastry' => 'aset/gambar/makanan/beef-puff-pastry.jpg',
                        'Choco Lava Cake' => 'aset/gambar/makanan/choco-lava-cake.jpg',
                        'Almond Croissant' => 'aset/gambar/makanan/almond-croissant.jpg',
                        'Cheesy Garlic Toast' => 'aset/gambar/makanan/cheesy-garlic-toast.jpg',
                        'Cireng Crispy Bumbu Rujak' => 'aset/gambar/makanan/cireng-crispy-bumbu-rujak.jpg',
                    ];

                    $petaLencana = [
                        'Kopi Susu Gula Aren' => 'BEST SELLER',
                        'Americano Spesialitas' => 'FAVORIT',
                        'Smoked Vanilla Cortado' => 'SPESIALITAS',
                        'Cold Brew Reserve' => 'RESERVE',
                        'Caramel Macchiato' => 'POPULER',
                        'Ceremonial Matcha Latte' => 'BEST SELLER',
                        'Artisan Hot Cacao Elixir' => 'SIGNATURE',
                        'Sparkling Lemon Herbs Tea' => 'SEGAR',
                        'Croissant Butter Cokelat' => 'FRESH BAKED',
                        'Wagyu Truffle Toastie' => 'CHEF\'S SPECIAL',
                        'Crispy Truffle Fries' => 'BEST SELLER',
                        'Choco Lava Cake' => 'SPESIALITAS',
                        'Almond Croissant' => 'FRESH BAKED',
                    ];

                    $petaDeskripsi = [
                        // Kopi
                        'Kopi Susu Gula Aren' => 'Double shot espresso arabika, susu pasteurisasi segar, dan gula aren murni organik.',
                        'Americano Spesialitas' => 'Ekstraksi espresso murni biji arabika Flores Bajawa dengan cita rasa cokelat dan jeruk segar.',
                        'Smoked Vanilla Cortado' => 'Espresso berimbang dengan susu bertekstur microfoam halus dan ekstrak vanilla alami.',
                        'Cold Brew Reserve' => 'Seduhan dingin 16 jam menghasilkan karakter rasa kopi yang lembut, floral, dan rendah asam.',
                        'Espresso Single Origin' => 'Satu shot murni konsentrasi kopi pilihan dengan crema tebal berwarna hazelnut keemasan.',
                        'Caramel Macchiato' => 'Espresso berpadu sirup vanilla, susu hangat lembut, dan kucuran saus karamel lezat.',
                        'Cafe Latte Klasik' => 'Perpaduan seimbang espresso dan steamed milk gurih berhiaskan seni latte art barista.',
                        'Cappuccino Tradisional' => 'Komposisi klasik seimbang antara espresso, susu panas, dan busa susu tebal lembut.',
                        'Manual Brew V60' => 'Penyeduhan manual tetes demi tetes menonjolkan aroma buah dan keasaman segar alami biji kopi.',
                        'Affogato Vanilla' => 'Dua scoop es krim vanilla premium disiram satu shot espresso arabika panas pekat.',

                        // Non-Kopi
                        'Ceremonial Matcha Latte' => 'Bubuk matcha seremonial Uji Jepang berpadu dengan kelembutan susu segar murni.',
                        'Artisan Hot Cacao Elixir' => 'Cokelat hitam murni 70% asal Sulawesi diseduh hangat kental kaya antioksidan alami.',
                        'Sparkling Lemon Herbs Tea' => 'Seduhan teh artisan bunga chamomile dengan perasan lemon segar dan madu hutan.',
                        'Earl Grey Milk Tea' => 'Seduhan daun teh hitam beraroma minyak bergamot Italia dipadukan susu creamy lembut.',
                        'Strawberry Hibiscus Tea' => 'Infusi bunga rosella merah asam manis berpadu sari buah stroberi asli yang menyegarkan.',
                        'Hojicha Roasted Latte' => 'Teh hijau panggang aromatik berkarakter nutty berpadu dengan susu hangat menenangkan.',
                        'Taro Velvet Cream' => 'Minuman umbi talas manis bertekstur lembut dengan sentuhan rasa vanila yang kaya.',
                        'Red Velvet Frappe' => 'Blended minuman red velvet dengan aroma kakao lembut berbalut krim kocok tebal di atasnya.',
                        'Chamomile Honey Tea' => 'Seduhan bunga kamomil murni berkhasiat menenangkan pikiran dengan sentuhan madu alami.',
                        'Fresh Lychee Sparkler' => 'Air soda dingin segar dengan sirup leci manis dan buah leci utuh di dalamnya.',

                        // Makanan
                        'Croissant Butter Cokelat' => 'Pastry mentega Prancis dengan lapisan renyah garing di luar dan lelehan cokelat di dalam.',
                        'Wagyu Truffle Toastie' => 'Roti brioche panggang gurih berisi irisan daging lembut dan olesan saus truffle wangi.',
                        'Crispy Truffle Fries' => 'Kentang goreng renyah bumbu garam laut Mediterania dengan aroma minyak truffle harum.',
                        'Roti Bakar Coklat Keju' => 'Roti tawar panggang tebal dengan taburan keju cheddar parut melimpah dan susu cokelat.',
                        'Pain Au Chocolat' => 'Pastry berlapis mentega murni dengan dua batang cokelat panggang Prancis di bagian tengah.',
                        'Beef Puff Pastry' => 'Pastry renyah keemasan berisikan daging cincang berbumbu rempah gurih nan hangat.',
                        'Choco Lava Cake' => 'Kue bolu cokelat lembut dengan lelehan cokelat murni hangat lumer saat dipotong.',
                        'Almond Croissant' => 'Croissant mentega dengan isian krim almond manis dan taburan almond panggang renyah.',
                        'Cheesy Garlic Toast' => 'Roti baguette panggang renyah dengan olesan mentega bawang putih harum dan keju mozzarella.',
                        'Cireng Crispy Bumbu Rujak' => 'Camilan aci goreng garing di luar kenyal di dalam, disajikan bersama saus rujak pedas manis.',
                    ];
                @endphp

                @forelse($produk as $item)
                    @php
                        $imgFile = $petaGambar[$item->nama_produk] ?? 'aset/gambar/hero-kopi.jpg';
                        $badge = $petaLencana[$item->nama_produk] ?? 'TERSEDIA';
                        $kategoriNama = $item->kategori->nama_kategori ?? 'Menu';
                        $desc = $petaDeskripsi[$item->nama_produk] ?? 'Sajian menu pilihan kedai yang diracik higienis dan nikmat.';
                    @endphp

                    <div class="col-lg-4 col-md-6 menu-item-card" data-category="{{ $kategoriNama }}">
                        <div class="card-atelier h-100 d-flex flex-column justify-content-between p-3 bg-white">
                            <div>
                                <!-- Foto Produk Lokal Proyek Terstruktur -->
                                <div class="card-image-wrap rounded mb-3" style="height: 220px;">
                                    <img src="{{ asset($imgFile) }}" alt="{{ $item->nama_produk }}" class="w-100 h-100">
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge-editorial badge-dark-pill">{{ $badge }}</span>
                                    </div>
                                    <div class="position-absolute bottom-0 end-0 m-2">
                                        <span class="badge-editorial badge-soft-pill">Per {{ ucfirst($item->satuan) }}</span>
                                    </div>
                                </div>

                                <!-- Kategori & Judul -->
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="tracking-editorial text-muted" style="font-size: 0.65rem;">
                                        {{ strtoupper($kategoriNama) }} • {{ strtoupper($item->satuan) }}
                                    </span>
                                    <span class="text-success small d-flex align-items-center gap-1" style="font-size: 0.72rem;">
                                        <span class="pulse-dot"></span> Stok: {{ $item->stok }}
                                    </span>
                                </div>

                                <h5 class="font-serif fw-bold text-dark mb-1" style="font-size: 1.12rem;">
                                    {{ $item->nama_produk }}
                                </h5>

                                <p class="text-muted small mb-3" style="line-height: 1.4; font-size: 0.8rem;">
                                    {{ $desc }}
                                </p>
                            </div>

                            <!-- Status Ketersediaan Statis Bersih -->
                            <div class="pt-3 border-top border-soft d-flex align-items-center justify-content-end">
                                <span class="badge bg-light text-dark border border-soft px-3 py-2 fw-medium" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                    Tersedia di Kasir
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h5 class="font-serif text-dark">Belum ada menu yang terdaftar</h5>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. FILOSOFI BIJI -->
    <section id="filosofi" class="py-5 py-lg-6 border-bottom border-soft bg-white">
        <div class="container py-3">
            <div class="row align-items-center gy-5">
                <!-- Teks Cerita Kiri -->
                <div class="col-lg-6 pe-lg-5">
                    <span class="tracking-editorial text-muted fw-bold d-block mb-2" style="font-size: 0.7rem;">FILOSOFI BIJI & PROSES SANGRAI</span>
                    <h2 class="font-serif display-5 fw-normal text-dark lh-1 mb-4">
                        Dari Tanah Vulkanik Nusantara hingga Cangkir Anda.
                    </h2>

                    <p class="text-muted fs-6 lh-base mb-3" style="line-height: 1.6;">
                        Di Kafeina, kami meyakini bahwa setiap cangkir kopi membawa jejak cerita panjang: kesuburan tanah vulkanik tempat biji kopi tumbuh, kabut pagi yang menyelimuti perkebunan, hingga ketulusan tangan para petani lokal Toraja, Gayo, dan Flores.
                    </p>
                    <p class="text-muted fs-6 lh-base mb-4" style="line-height: 1.6;">
                        Setiap biji disangrai dalam kelompok kecil (<em>micro-batch</em>) menggunakan mesin berteknologi kontrol udara presisi untuk mempertahankan karakter rasa manis karamel dan aroma buah asli tanpa residu pahit berlebih.
                    </p>

                    <!-- Kotak Profil Rasa Seduhan -->
                    <div class="p-3 bg-card-alt rounded border border-soft d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <span class="tracking-editorial text-muted d-block" style="font-size: 0.65rem;">PROFIL SEDUHAN UTAMA</span>
                            <h6 class="font-serif fw-bold text-dark mb-0">Kafeina Grand Cru Balance</h6>
                        </div>
                        <div class="d-flex align-items-center gap-3 text-muted small" style="font-size: 0.78rem;">
                            <div><strong class="text-dark">Keasaman:</strong> 3.8 / 5</div>
                            <div><strong class="text-dark">Ketebalan:</strong> 4.6 / 5</div>
                            <div><strong class="text-dark">Manis Alami:</strong> 4.9 / 5</div>
                        </div>
                    </div>
                </div>

                <!-- Foto Mesin Sangrai Lokal Proyek -->
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="rounded overflow-hidden shadow-elevated" style="height: 420px;">
                            <img src="{{ asset('aset/gambar/cerita-sangrai.jpg') }}" 
                                 alt="Mesin Sangrai Kopi" 
                                 class="w-100 h-100 object-fit-cover">
                        </div>

                        <div class="position-absolute bottom-0 start-0 m-4 p-3 bg-white border border-soft shadow-sm rounded d-none d-sm-block" style="max-width: 260px;">
                            <span class="tracking-editorial text-muted d-block mb-1" style="font-size: 0.62rem;">PROSES SANGRAI</span>
                            <div class="fw-semibold text-dark small">Small Batch Artisan Roasting</div>
                            <div class="text-muted small" style="font-size: 0.75rem;">Disangrai segar maksimal 7 hari sebelum disajikan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SUASANA KEDAI & JAM OPERASIONAL -->
    <section id="jam-operasional" class="py-5 py-lg-6" style="background-color: var(--bg-body);">
        <div class="container py-3">
            <div class="p-4 p-lg-5 rounded-4 position-relative overflow-hidden shadow-elevated" 
                 style="background: linear-gradient(135deg, #1b120d 0%, #291b14 100%); color: #ffffff;">

                <div class="row align-items-center gy-4 position-relative" style="z-index: 2;">
                    <div class="col-lg-7">
                        <span class="badge-editorial bg-white text-dark mb-3">SUASANA & RUANG KEDAI</span>
                        <h2 class="font-serif display-5 fw-normal text-white lh-1 mb-3">
                            Nikmati Suasana Nyaman & Ruang Santai di Kedai Kami.
                        </h2>
                        <p class="text-white-50 fs-6 mb-0 pe-lg-4" style="line-height: 1.6;">
                            Rasakan ketenangan suasana kedai kami dengan aroma biji kopi yang baru disangrai, sajian kudapan hangat dari oven, dan layanan ramah barista untuk menemani waktu santai maupun diskusi Anda.
                        </p>
                    </div>

                    <!-- Kotak Jadwal Statis -->
                    <div class="col-lg-5">
                        <div class="p-4 rounded-3 border border-secondary border-opacity-25" style="background-color: rgba(255, 255, 255, 0.05); backdrop-filter: blur(8px);">
                            <span class="text-white-50 tracking-editorial d-block mb-1" style="font-size: 0.65rem;">JAM OPERASIONAL KEDAI</span>
                            <h4 class="font-serif text-white mb-3">Setiap Hari: 08:00 — 22:00 WIB</h4>

                            <div class="d-flex justify-content-between py-2 border-top border-white border-opacity-10 small">
                                <span class="text-white-50">Senin – Jumat</span>
                                <span class="text-white fw-semibold">08:00 – 22:00 WIB</span>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-top border-white border-opacity-10 small">
                                <span class="text-white-50">Sabtu – Minggu</span>
                                <span class="text-white fw-semibold">07:30 – 23:00 WIB</span>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-top border-white border-opacity-10 small">
                                <span class="text-white-50">Status Kasir POS</span>
                                <span class="text-success fw-semibold">Aktif & Siap Melayani</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="position-absolute top-0 end-0 rounded-circle" style="width: 350px; height: 350px; background: radial-gradient(circle, rgba(184, 131, 80, 0.15) 0%, rgba(0,0,0,0) 70%); z-index: 1;"></div>
            </div>
        </div>
    </section>
@endsection
