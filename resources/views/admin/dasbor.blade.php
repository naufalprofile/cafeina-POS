@extends('layout.dasbor')

@section('judul', 'Dasbor Administrator — Kafeina')
@section('judul_halaman', 'Ringkasan Kedai')
@section('subjudul_halaman', 'Pantauan pendapatan, stok produk, dan mutasi transaksi kedai')

@section('konten')
    <!-- Kartu Statistik Utama -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <x-kartu-statistik label="TOTAL PENDAPATAN" :nilai="'Rp ' . number_format($totalPendapatan, 0, ',', '.')"
                :keterangan="'Hari ini: Rp ' . number_format($pendapatanHariIni, 0, ',', '.')" ikon="bi-cash-stack" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-kartu-statistik label="TOTAL TRANSAKSI" :nilai="$totalTransaksi" keterangan="Seluruh nota penjualan tunai"
                ikon="bi-receipt" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-kartu-statistik label="MENU PRODUK" :nilai="$totalProdukAktif . ' / ' . $totalProduk"
                :keterangan="$totalKategori . ' Kategori • ' . $totalPengguna . ' Staf'" ikon="bi-cup-hot" />
        </div>
        <div class="col-sm-6 col-xl-3">
            <x-kartu-statistik label="PAJAK OTOMATIS" :nilai="$tarifPajak . '%'" keterangan="Konfigurasi tetap di kode POS"
                ikon="bi-percent" />
        </div>
    </div>

    <div class="row g-4">
        <!-- Peringatan Stok Minimum -->
        <div class="col-lg-5">
            <div class="card-atelier p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-soft">
                    <div>
                        <h6 class="font-serif fw-bold mb-0">Peringatan Stok Minimum</h6>
                        <span class="text-muted" style="font-size: 0.72rem;">Menu dengan stok &le; batas minimum</span>
                    </div>
                    <a href="{{ route('admin.produk') }}" class="link-atelier" style="font-size: 0.74rem;">Kelola Stok</a>
                </div>

                @forelse($produkStokMenipis as $item)
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom border-soft">
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 0.82rem;">{{ $item->nama_produk }}</div>
                            <span class="text-muted" style="font-size: 0.7rem;">{{ $item->kategori->nama_kategori ?? '-' }} •
                                Min: {{ $item->stok_minimum }} {{ $item->satuan }}</span>
                        </div>
                        <span class="badge bg-danger bg-opacity-10 text-danger fw-semibold px-2 py-1"
                            style="font-size: 0.72rem;">
                            Sisa {{ $item->stok }} {{ $item->satuan }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted" style="font-size: 0.8rem;">
                        <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                        Seluruh stok menu dalam kondisi aman.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Penjualan Terbaru -->
        <div class="col-lg-7">
            <div class="card-atelier p-3 bg-white h-100">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-soft">
                    <div>
                        <h6 class="font-serif fw-bold mb-0">Transaksi Penjualan Terbaru</h6>
                        <span class="text-muted" style="font-size: 0.72rem;">5 transaksi kasir terakhir</span>
                    </div>
                    <a href="{{ route('admin.penjualan') }}" class="link-atelier" style="font-size: 0.74rem;">Lihat
                        Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Kasir</th>
                                <th>Pajak (10%)</th>
                                <th class="text-end">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penjualanTerbaru as $trx)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.penjualan.detail', $trx) }}" class="link-atelier fw-semibold">
                                            {{ $trx->nomor_invoice }}
                                        </a>
                                    </td>
                                    <td>{{ $trx->pengguna->nama ?? '-' }}</td>
                                    <td class="text-muted">Rp {{ number_format($trx->total_pajak, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold text-dark">Rp
                                        {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada transaksi penjualan tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Riwayat Mutasi Stok Terbaru -->
        <div class="col-12">
            <div class="card-atelier p-3 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom border-soft">
                    <div>
                        <h6 class="font-serif fw-bold mb-0">Riwayat Pergerakan Stok Terbaru</h6>
                    </div>
                    <a href="{{ route('admin.riwayat-stok') }}" class="link-atelier" style="font-size: 0.74rem;">Lihat
                        Selengkapnya</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.8rem;">
                        <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                            <tr>
                                <th>Menu Produk</th>
                                <th>Jenis</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center">Sebelum &rarr; Sesudah</th>
                                <th>Petugas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatStokTerbaru as $riwayat)
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $riwayat->produk->nama_produk ?? '-' }}</td>
                                    <td>
                                        <span
                                            class="badge {{ $riwayat->jenis === 'masuk' ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }} fw-semibold"
                                            style="font-size: 0.68rem;">
                                            {{ strtoupper($riwayat->jenis) }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold">{{ $riwayat->jumlah }}</td>
                                    <td class="text-center text-muted">{{ $riwayat->stok_sebelum }} &rarr; <strong
                                            class="text-dark">{{ $riwayat->stok_sesudah }}</strong></td>
                                    <td>{{ $riwayat->pengguna->nama ?? '-' }}</td>
                                    <td class="text-muted small">{{ $riwayat->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat stok tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection