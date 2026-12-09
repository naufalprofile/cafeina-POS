@extends('layout.dasbor')

@section('judul', 'Rincian Transaksi ' . $penjualan->nomor_invoice . ' — Kafeina')
@section('judul_halaman', 'Rincian Transaksi')
@section('subjudul_halaman', 'Nomor Invoice: ' . $penjualan->nomor_invoice)

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
        <a href="{{ route('admin.penjualan') }}" class="btn-luxury-outline btn-luxury-sm">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Laporan Penjualan</span>
        </a>
        <a href="{{ route('admin.penjualan.invoice', $penjualan) }}" class="btn-luxury-dark btn-luxury-sm">
            <i class="bi bi-printer"></i>
            <span>Cetak Invoice</span>
        </a>
    </div>

    <div class="card-atelier p-4 bg-white mx-auto" style="max-width: 720px;">
        <div class="d-flex flex-wrap justify-content-between align-items-start pb-3 mb-3 border-bottom border-soft gap-2">
            <div>
                <span class="badge-editorial badge-dark-pill mb-1">INVOICE PENJUALAN</span>
                <h5 class="font-serif fw-bold text-dark mb-0">{{ $penjualan->nomor_invoice }}</h5>
                <span class="text-muted small">{{ $penjualan->tanggal_penjualan->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="text-md-end">
                <div class="text-muted small">Dilayani Oleh:</div>
                <strong class="text-dark">{{ $penjualan->pengguna->nama ?? '-' }}</strong>
            </div>
        </div>

        <div class="table-responsive mb-3">
            <table class="table table-sm align-middle mb-0" style="font-size: 0.82rem;">
                <thead class="table-light text-muted" style="font-size: 0.68rem; text-transform: uppercase;">
                    <tr>
                        <th>Menu Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan->detailPenjualan as $detail)
                        <tr>
                            <td class="fw-semibold text-dark py-2">{{ $detail->produk->nama_produk ?? '-' }}</td>
                            <td class="text-center">{{ $detail->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-top border-soft pt-3" style="font-size: 0.84rem;">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Subtotal</span>
                <span>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Diskon</span>
                <span>- Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</span>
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
            <div class="d-flex justify-content-between fw-semibold text-success">
                <span>Kembalian</span>
                <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
@endsection
