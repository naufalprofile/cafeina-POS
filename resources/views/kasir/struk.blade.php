@extends('layout.struk')

@section('judul', 'Struk ' . $penjualan->nomor_invoice . ' — Kafeina')

@section('konten')
    <!-- Bar Aksi Non-Cetak -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-3 no-print">
        <a href="{{ route('kasir.riwayat') }}" class="btn btn-sm btn-light border border-soft px-3 py-1 fw-semibold" style="font-size: 0.72rem;">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Transaksi
        </a>
        <button type="button" onclick="window.print()" class="btn-luxury-dark btn-luxury-sm">
            <i class="bi bi-printer"></i>
            <span>Cetak Struk</span>
        </button>
    </div>

    <x-struk-termal :penjualan="$penjualan" />
@endsection
