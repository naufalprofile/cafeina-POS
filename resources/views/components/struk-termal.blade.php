@props(['penjualan'])

<style>
    .struk-termal {
        width: 100%;
        max-width: 350px;
        background: #ffffff;
        border: 1px solid #d8cfc2;
        border-radius: 3px;
        padding: 22px 20px;
        box-shadow: 0 14px 36px rgba(26, 18, 14, 0.14);
        font-family: 'Courier New', Courier, monospace;
        color: #1a120e;
        font-size: 12px;
        line-height: 1.45;
    }
    .struk-garis-putus {
        border-top: 1px dashed #796f66;
        margin: 9px 0;
    }
    .struk-garis-ganda {
        border-top: 2px dashed #1a120e;
        margin: 9px 0;
    }
    .struk-barcode {
        height: 28px;
        width: 82%;
        margin: 8px auto 4px;
        background: repeating-linear-gradient(
            90deg,
            #1a120e 0px, #1a120e 2px,
            transparent 2px, transparent 4px,
            #1a120e 4px, #1a120e 5px,
            transparent 5px, transparent 8px,
            #1a120e 8px, #1a120e 11px,
            transparent 11px, transparent 13px
        );
    }
    @media print {
        .struk-termal {
            max-width: 100%;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div class="struk-termal struk-cetak">
    <!-- Kop Kedai -->
    <div class="text-center">
        <div class="fw-bold" style="font-size: 16px; letter-spacing: 2px;">KAFEINA</div>
        <div style="font-size: 10px;">Kedai Kopi Spesialitas &amp; Kudapan</div>
        <div style="font-size: 10px;">Jl. Senopati No. 48, Kebayoran Baru</div>
        <div style="font-size: 10px;">Jakarta Selatan 12190 | (021) 720-4810</div>
    </div>

    <div class="struk-garis-ganda"></div>

    <!-- Informasi Lengkap Transaksi -->
    <div style="font-size: 11px;">
        <div class="d-flex justify-content-between">
            <span>No. Struk</span>
            <span class="fw-bold">{{ $penjualan->nomor_invoice }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Tanggal</span>
            <span>{{ $penjualan->tanggal_penjualan->format('d/m/Y H:i:s') }} WIB</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Kasir</span>
            <span>{{ $penjualan->pengguna->nama ?? '-' }} (#{{ str_pad((string) $penjualan->pengguna_id, 3, '0', STR_PAD_LEFT) }})</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Pembayaran</span>
            <span>TUNAI (CASH) &mdash; LUNAS</span>
        </div>
    </div>

    <div class="struk-garis-putus"></div>

    <!-- Header Kolom Item -->
    <div class="d-flex justify-content-between fw-bold" style="font-size: 10px;">
        <span>ITEM PESANAN</span>
        <span>SUBTOTAL</span>
    </div>
    <div class="struk-garis-putus"></div>

    <!-- Rincian Semua Produk yang Dibeli -->
    <div>
        @foreach($penjualan->detailPenjualan as $item)
            <div class="mb-2">
                <div class="fw-bold">{{ $item->produk->nama_produk ?? '-' }}</div>
                <div class="d-flex justify-content-between" style="font-size: 11px;">
                    <span>{{ $item->jumlah }} {{ $item->produk->satuan ?? 'pcs' }} &times; Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="struk-garis-putus"></div>

    <!-- Rincian Perhitungan Lengkap -->
    <div style="font-size: 11px;">
        <div class="d-flex justify-content-between">
            <span>Total Item / Qty</span>
            <span>{{ $penjualan->detailPenjualan->count() }} Jenis / {{ $penjualan->detailPenjualan->sum('jumlah') }} Item</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Subtotal</span>
            <span>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Diskon</span>
            <span>- Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>DPP</span>
            <span>Rp {{ number_format($penjualan->subtotal - $penjualan->diskon, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Pajak ({{ (int) $penjualan->persentase_pajak }}%)</span>
            <span>Rp {{ number_format($penjualan->total_pajak, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="struk-garis-ganda"></div>

    <!-- Total Akhir, Tunai, Kembalian -->
    <div>
        <div class="d-flex justify-content-between fw-bold" style="font-size: 14px;">
            <span>TOTAL BAYAR</span>
            <span>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between mt-1" style="font-size: 11px;">
            <span>TUNAI DITERIMA</span>
            <span>Rp {{ number_format($penjualan->uang_diterima, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between fw-bold" style="font-size: 12px;">
            <span>KEMBALIAN</span>
            <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="struk-garis-putus"></div>

    <!-- Penutup & Barcode Struk Asli -->
    <div class="text-center" style="font-size: 10px;">
        <div class="fw-bold">TERIMA KASIH ATAS KUNJUNGAN ANDA</div>
        <div>Harga sudah termasuk pajak {{ (int) $penjualan->persentase_pajak }}% (PB1).</div>
        <div>Simpan struk ini sebagai bukti pembayaran sah.</div>
        <div class="struk-barcode" aria-hidden="true"></div>
        <div style="font-size: 9px; letter-spacing: 1px;">*{{ $penjualan->nomor_invoice }}*</div>
    </div>
</div>
