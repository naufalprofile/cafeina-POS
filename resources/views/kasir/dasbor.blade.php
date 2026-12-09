@extends('layout.dasbor')

@section('judul', 'Terminal Kasir POS — Kafeina')
@section('judul_halaman', 'Terminal Kasir POS')
@section('subjudul_halaman', 'Pilih menu untuk membuat transaksi tunai • Pajak Otomatis ' . (int) $tarifPajak . '%')

@section('konten')
    <!-- Statistik Ringkas Shift Kasir -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <x-kartu-statistik
                label="TRANSAKSI SAYA HARI INI"
                :nilai="$transaksiHariIni"
                keterangan="Nota berhasil diproses"
                ikon="bi-bag-check"
            />
        </div>
        <div class="col-sm-4">
            <x-kartu-statistik
                label="OMZET SAYA HARI INI"
                :nilai="'Rp ' . number_format($omzetHariIni, 0, ',', '.')"
                keterangan="Termasuk pajak 10%"
                ikon="bi-cash-coin"
            />
        </div>
        <div class="col-sm-4">
            <x-kartu-statistik
                label="TARIF PAJAK SISTEM"
                :nilai="(int) $tarifPajak . '%'"
                keterangan="Otomatis saat checkout"
                ikon="bi-percent"
            />
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Katalog Pilihan Menu (Kiri) -->
        <div class="col-lg-7 col-xl-8">
            <div class="card-atelier p-3 bg-white">
                <!-- Filter & Pencarian -->
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 pb-3 mb-3 border-bottom border-soft">
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="nav-pill-filter active" onclick="posFilterKategori('semua', this)">
                            Semua
                        </button>
                        @foreach($daftarKategori as $kat)
                            <button type="button" class="nav-pill-filter" onclick="posFilterKategori('{{ $kat->id }}', this)">
                                {{ $kat->nama_kategori }}
                            </button>
                        @endforeach
                    </div>

                    <input type="text"
                           id="posPencarianMenu"
                           class="form-control-atelier"
                           style="max-width: 220px;"
                           placeholder="Cari menu kedai..."
                           oninput="posTerapkanFilter()">
                </div>

                <!-- Grid Kartu Produk -->
                <div class="row g-2" id="posGridProduk">
                    @forelse($daftarProduk as $produk)
                        <div class="col-6 col-md-4 col-xl-3 pos-item-wrapper"
                             data-kategori="{{ $produk->kategori_id }}"
                             data-nama="{{ strtolower($produk->nama_produk) }}">
                            <button type="button"
                                    class="pos-product-card p-2"
                                    onclick="tambahKeKeranjang({{ $produk->id }}, @js($produk->nama_produk), {{ (float) $produk->harga }}, {{ $produk->stok }}, @js($produk->satuan))"
                                    {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                <div class="w-100">
                                    <!-- Gambar Produk Lokal Sesuai Kategori -->
                                    <div class="position-relative overflow-hidden rounded mb-2 bg-card-alt" style="height: 105px;">
                                        <img src="{{ asset($produk->pathGambar()) }}"
                                             alt="{{ $produk->nama_produk }}"
                                             class="w-100 h-100 object-fit-cover">
                                        <span class="badge bg-white bg-opacity-90 text-dark border border-soft position-absolute top-0 start-0 m-1" style="font-size: 0.56rem;">
                                            {{ $produk->kategori->nama_kategori ?? 'Menu' }}
                                        </span>
                                        <span class="badge {{ $produk->stok > $produk->stok_minimum ? 'bg-success' : 'bg-danger' }} text-white position-absolute bottom-0 end-0 m-1" style="font-size: 0.56rem;">
                                            Stok: {{ $produk->stok }}
                                        </span>
                                    </div>
                                    <div class="fw-semibold text-dark mb-1" style="font-size: 0.8rem; line-height: 1.25;">
                                        {{ $produk->nama_produk }}
                                    </div>
                                </div>
                                <div class="pt-2 border-top border-soft mt-1 d-flex align-items-center justify-content-between w-100">
                                    <span class="fw-bold text-dark" style="font-size: 0.82rem;">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </span>
                                    <i class="bi bi-plus-circle-fill" style="color: var(--accent-warm);"></i>
                                </div>
                            </button>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            Belum ada menu aktif tersedia.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Panel Keranjang & Checkout Tunai (Kanan) -->
        <div class="col-lg-5 col-xl-4">
            <div class="card-atelier p-3 bg-white position-sticky" style="top: 76px;">
                <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom border-soft">
                    <div>
                        <h6 class="font-serif fw-bold mb-0">Keranjang Pesanan</h6>
                        <span class="text-muted" style="font-size: 0.7rem;">Pembayaran Tunai • Pajak {{ (int) $tarifPajak }}%</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="kosongkanKeranjang()" style="font-size: 0.7rem;">
                        Bersihkan
                    </button>
                </div>

                <!-- Daftar Item Keranjang -->
                <div id="posDaftarKeranjang" class="mb-3" style="max-height: 250px; overflow-y: auto;">
                    <div class="text-center py-4 text-muted" style="font-size: 0.8rem;">
                        <i class="bi bi-cart3 fs-4 d-block mb-1"></i>
                        Klik menu di sebelah kiri untuk menambahkan pesanan.
                    </div>
                </div>

                <!-- Form Checkout -->
                <form action="{{ route('kasir.transaksi') }}" method="POST" id="formCheckoutKasir">
                    @csrf
                    <div id="posHiddenItems"></div>

                    <div class="border-top border-soft pt-2 mb-2">
                        <label for="posInputDiskon" class="form-label-atelier">Diskon (Rp)</label>
                        <input type="number"
                               name="diskon"
                               id="posInputDiskon"
                               class="form-control-atelier w-100"
                               min="0"
                               value="0"
                               oninput="hitungRingkasan()">
                    </div>

                    <!-- Rincian Perhitungan -->
                    <div class="p-2 bg-card-alt rounded border border-soft mb-2" style="font-size: 0.78rem;">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal</span>
                            <span id="teksSubtotal" class="fw-semibold">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Diskon</span>
                            <span id="teksDiskon" class="text-danger">- Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Pajak Otomatis ({{ (int) $tarifPajak }}%)</span>
                            <span id="teksPajak" class="fw-semibold">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 mt-1 border-top border-soft fw-bold text-dark fs-6">
                            <span>Total Bayar</span>
                            <span id="teksTotalBayar">Rp 0</span>
                        </div>
                    </div>

                    <!-- Uang Tunai Diterima -->
                    <div class="mb-2">
                        <label for="posInputTunai" class="form-label-atelier">Uang Diterima (Tunai)</label>
                        <input type="number"
                               name="uang_diterima"
                               id="posInputTunai"
                               class="form-control-atelier w-100 fw-bold"
                               min="0"
                               value="0"
                               oninput="hitungRingkasan()"
                               required>

                        <!-- Tombol Cepat Nominal -->
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            <button type="button" class="btn btn-sm btn-light border border-soft" style="font-size: 0.68rem;" onclick="setUangPas()">Uang Pas</button>
                            <button type="button" class="btn btn-sm btn-light border border-soft" style="font-size: 0.68rem;" onclick="setUangTunai(20000)">Rp20.000</button>
                            <button type="button" class="btn btn-sm btn-light border border-soft" style="font-size: 0.68rem;" onclick="setUangTunai(50000)">Rp50.000</button>
                            <button type="button" class="btn btn-sm btn-light border border-soft" style="font-size: 0.68rem;" onclick="setUangTunai(100000)">Rp100.000</button>
                        </div>
                    </div>

                    <!-- Kembalian -->
                    <div class="d-flex justify-content-between align-items-center py-2 px-2 mb-3 rounded border border-soft bg-white" style="font-size: 0.82rem;">
                        <span class="text-muted">Kembalian</span>
                        <span id="teksKembalian" class="fw-bold text-success">Rp 0</span>
                    </div>

                    <button type="submit" id="btnCheckout" class="btn-atelier-submit" disabled>
                        <i class="bi bi-check2-circle"></i>
                        <span>PROSES PEMBAYARAN TUNAI</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('skrip')
<script>
    const TARIF_PAJAK = {{ (float) $tarifPajak }};
    let keranjang = [];
    let kategoriAktif = 'semua';
    let totalBayarTerakhir = 0;

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function posFilterKategori(kategoriId, btn) {
        kategoriAktif = kategoriId;
        document.querySelectorAll('.nav-pill-filter').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');
        posTerapkanFilter();
    }

    function posTerapkanFilter() {
        const kataKunci = (document.getElementById('posPencarianMenu').value || '').toLowerCase().trim();
        document.querySelectorAll('.pos-item-wrapper').forEach(el => {
            const cocokKat = kategoriAktif === 'semua' || el.getAttribute('data-kategori') === kategoriAktif;
            const cocokNama = !kataKunci || el.getAttribute('data-nama').includes(kataKunci);
            el.style.display = (cocokKat && cocokNama) ? '' : 'none';
        });
    }

    function tambahKeKeranjang(id, nama, harga, stokMaks, satuan) {
        const ada = keranjang.find(item => item.id === id);
        if (ada) {
            if (ada.jumlah >= stokMaks) {
                tampilkanToast('Stok "' + nama + '" maksimal hanya ' + stokMaks + ' ' + satuan + '.', 'peringatan');
                return;
            }
            ada.jumlah += 1;
        } else {
            if (stokMaks <= 0) {
                return;
            }
            keranjang.push({ id, nama, harga, stokMaks, satuan, jumlah: 1 });
        }
        renderKeranjang();
    }

    function ubahJumlah(id, delta) {
        const idx = keranjang.findIndex(item => item.id === id);
        if (idx === -1) return;

        const baru = keranjang[idx].jumlah + delta;
        if (baru <= 0) {
            keranjang.splice(idx, 1);
        } else if (baru > keranjang[idx].stokMaks) {
            tampilkanToast('Jumlah melebihi stok tersedia (' + keranjang[idx].stokMaks + ').', 'peringatan');
            return;
        } else {
            keranjang[idx].jumlah = baru;
        }
        renderKeranjang();
    }

    function kosongkanKeranjang() {
        keranjang = [];
        document.getElementById('posInputDiskon').value = 0;
        document.getElementById('posInputTunai').value = 0;
        renderKeranjang();
    }

    function setUangTunai(nominal) {
        document.getElementById('posInputTunai').value = nominal;
        hitungRingkasan();
    }

    function setUangPas() {
        document.getElementById('posInputTunai').value = Math.round(totalBayarTerakhir);
        hitungRingkasan();
    }

    function renderKeranjang() {
        const wadah = document.getElementById('posDaftarKeranjang');
        const hiddenWadah = document.getElementById('posHiddenItems');
        hiddenWadah.innerHTML = '';

        if (keranjang.length === 0) {
            wadah.innerHTML = `
                <div class="text-center py-4 text-muted" style="font-size: 0.8rem;">
                    <i class="bi bi-cart3 fs-4 d-block mb-1"></i>
                    Klik menu di sebelah kiri untuk menambahkan pesanan.
                </div>`;
            hitungRingkasan();
            return;
        }

        let html = '';
        keranjang.forEach((item, index) => {
            const sub = item.harga * item.jumlah;
            html += `
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-soft gap-2">
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.8rem;">${item.nama}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">${formatRupiah(item.harga)} &times; ${item.jumlah} = <strong>${formatRupiah(sub)}</strong></div>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="ubahJumlah(${item.id}, -1)">-</button>
                        <span class="fw-bold px-1" style="font-size: 0.78rem;">${item.jumlah}</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="ubahJumlah(${item.id}, 1)">+</button>
                    </div>
                </div>`;

            hiddenWadah.innerHTML += `
                <input type="hidden" name="items[${index}][produk_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][jumlah]" value="${item.jumlah}">`;
        });

        wadah.innerHTML = html;
        hitungRingkasan();
    }

    function hitungRingkasan() {
        const subtotal = keranjang.reduce((acc, item) => acc + (item.harga * item.jumlah), 0);
        let diskon = parseFloat(document.getElementById('posInputDiskon').value) || 0;
        if (diskon < 0) diskon = 0;
        if (diskon > subtotal) diskon = subtotal;

        const dasarPajak = Math.max(0, subtotal - diskon);
        const pajak = dasarPajak * (TARIF_PAJAK / 100);
        const totalBayar = dasarPajak + pajak;
        totalBayarTerakhir = totalBayar;

        const tunai = parseFloat(document.getElementById('posInputTunai').value) || 0;
        const selisih = tunai - totalBayar;

        document.getElementById('teksSubtotal').textContent = formatRupiah(subtotal);
        document.getElementById('teksDiskon').textContent = '- ' + formatRupiah(diskon);
        document.getElementById('teksPajak').textContent = formatRupiah(pajak);
        document.getElementById('teksTotalBayar').textContent = formatRupiah(totalBayar);

        const kembalianEl = document.getElementById('teksKembalian');
        const btnCheckout = document.getElementById('btnCheckout');

        if (keranjang.length === 0) {
            kembalianEl.textContent = 'Rp 0';
            kembalianEl.className = 'fw-bold text-muted';
            btnCheckout.disabled = true;
            return;
        }

        if (selisih < 0) {
            kembalianEl.textContent = 'Kurang ' + formatRupiah(Math.abs(selisih));
            kembalianEl.className = 'fw-bold text-danger';
            btnCheckout.disabled = true;
        } else {
            kembalianEl.textContent = formatRupiah(selisih);
            kembalianEl.className = 'fw-bold text-success';
            btnCheckout.disabled = false;
        }
    }
</script>
@endpush
