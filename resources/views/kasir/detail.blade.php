@extends('layout.dasbor')

@section('judul', 'Detail Transaksi ' . $penjualan->nomor_invoice . ' — Kafeina')
@section('judul_halaman', 'Detail Transaksi')
@section('subjudul_halaman', 'Rincian lengkap nota ' . $penjualan->nomor_invoice)

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('kasir.riwayat') }}" class="btn-luxury-outline btn-luxury-sm">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Riwayat</span>
        </a>
        <a href="{{ route('kasir.struk', $penjualan) }}" class="btn-luxury-dark btn-luxury-sm">
            <i class="bi bi-printer"></i>
            <span>Cetak Struk</span>
        </a>
    </div>

    <div class="card-atelier p-4 bg-white mx-auto" style="max-width: 720px;">
        <!-- Header Transaksi -->
        <div class="d-flex flex-wrap justify-content-between align-items-start pb-3 mb-3 border-bottom border-soft gap-3">
            <div>
                <span class="badge-editorial badge-dark-pill mb-1">DETAIL NOTA PENJUALAN</span>
                <h5 class="font-serif fw-bold text-dark mb-0">{{ $penjualan->nomor_invoice }}</h5>
                <div class="text-muted small mt-1">
                    <i class="bi bi-calendar3 me-1"></i>{{ $penjualan->tanggal_penjualan->format('d M Y, H:i:s') }} WIB
                </div>
            </div>
            <div class="text-md-end" style="font-size: 0.8rem;">
                <div class="text-muted">Kasir Bertugas: <strong class="text-dark">{{ $penjualan->pengguna->nama ?? '-' }}</strong></div>
                <div class="text-muted">Metode Pembayaran: <strong class="text-dark">Tunai (Cash)</strong></div>
                <span class="badge bg-success bg-opacity-10 text-success mt-1">LUNAS</span>
            </div>
        </div>

        <!-- Daftar Item Dibeli -->
        <div class="table-responsive mb-3">
            <table class="table table-sm align-middle mb-0" style="font-size: 0.82rem;">
                <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                    <tr>
                        <th>#</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan->detailPenjualan as $idx => $item)
                        <tr>
                            <td class="text-muted">{{ $idx + 1 }}</td>
                            <td class="fw-semibold text-dark py-2">{{ $item->produk->nama_produk ?? '-' }}</td>
                            <td>
                                <span class="badge bg-card-alt text-dark border border-soft" style="font-size: 0.65rem;">
                                    {{ $item->produk->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="text-center fw-semibold">{{ $item->jumlah }} {{ $item->produk->satuan ?? '' }}</td>
                            <td class="text-end fw-bold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Rincian Pembayaran -->
        <div class="border-top border-soft pt-3" style="font-size: 0.84rem;">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Subtotal ({{ $penjualan->detailPenjualan->sum('jumlah') }} item)</span>
                <span>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Diskon</span>
                <span class="text-danger">- Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Dasar Pengenaan Pajak</span>
                <span>Rp {{ number_format($penjualan->subtotal - $penjualan->diskon, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Pajak Otomatis ({{ (int) $penjualan->persentase_pajak }}%)</span>
                <span>Rp {{ number_format($penjualan->total_pajak, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-top border-bottom border-soft fw-bold fs-6 text-dark mb-2">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1 text-muted">
                <span>Uang Diterima (Tunai)</span>
                <span>Rp {{ number_format($penjualan->uang_diterima, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between fw-bold text-success">
                <span>Uang Kembalian</span>
                <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endsection
