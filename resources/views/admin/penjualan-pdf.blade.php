<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan PDF Penjualan — Kafeina</title>

    <!-- 100% Lokal Tanpa CDN & DNS -->
    <link rel="stylesheet" href="{{ asset('aset/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('aset/css/bootstrap-icons.min.css') }}">

    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 14mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Plus Jakarta Sans', Arial, Helvetica, sans-serif;
            color: #111111;
            background-color: #525659;
            margin: 0;
            padding: 0;
            font-size: 10.5px;
            line-height: 1.4;
        }
        .toolbar-pdf {
            position: sticky;
            top: 0;
            z-index: 100;
            background-color: #323639;
            color: #f1f1f1;
            padding: 10px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }
        .kertas-a4 {
            width: 297mm;
            min-height: 210mm;
            margin: 22px auto 32px;
            padding: 14mm 16mm;
            background-color: #ffffff;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.45);
        }
        .kop-surat {
            border-bottom: 3px double #111111;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul-laporan h1 {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin: 0 0 2px;
            color: #000000;
        }
        .tabel-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10px;
        }
        .tabel-meta td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .tabel-pdf {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10px;
        }
        .tabel-pdf th,
        .tabel-pdf td {
            border: 1px solid #222222;
            padding: 5px 6px;
            vertical-align: top;
        }
        .tabel-pdf thead th {
            background-color: #e9ecef !important;
            color: #000000 !important;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.4px;
            vertical-align: middle;
        }
        .tabel-pdf tbody tr:nth-child(even) td {
            background-color: #fafafa !important;
        }
        .tabel-pdf tfoot td {
            background-color: #f1f1f1 !important;
            font-weight: 700;
            border-top: 2px solid #000000;
            color: #000000;
        }
        .angka-tabular {
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .ringkasan-akhir {
            width: 340px;
            margin-left: auto;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 22px;
        }
        .ringkasan-akhir td {
            border: 1px solid #222222;
            padding: 4px 8px;
        }
        .ringkasan-akhir tr.total-bersih td {
            background-color: #e9ecef !important;
            font-weight: 700;
            font-size: 11px;
        }
        @media screen and (max-width: 1150px) {
            .kertas-a4 {
                width: 96%;
                min-height: auto;
                padding: 18px;
            }
        }
        @media print {
            body {
                background-color: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .kertas-a4 {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body>

    <!-- Bilah Toolbar Pratinjau PDF (Hilang Saat Cetak) -->
    <div class="toolbar-pdf d-flex flex-wrap align-items-center justify-content-between gap-2 no-print">
        <div class="d-flex align-items-center gap-2" style="font-size: 12px;">
            <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
            <span class="fw-semibold">Pratinjau Dokumen PDF — Laporan Penjualan (A4 Landscape)</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" onclick="window.print()" class="btn btn-light btn-sm fw-semibold px-3">
                <i class="bi bi-printer me-1"></i>Cetak / Simpan PDF
            </button>
            <a href="{{ route('admin.penjualan', request()->query()) }}" class="btn btn-outline-light btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Lembar Kertas A4 Standar Dokumen Resmi -->
    <div class="kertas-a4">
        <!-- Kop Surat Resmi -->
        <div class="kop-surat d-flex justify-content-between align-items-end">
            <div>
                <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 19px; font-weight: 700; letter-spacing: 1.5px; color: #000000;">
                    KAFEINA
                </div>
                <div style="font-size: 10px; color: #333333;">
                    Kedai Kopi Spesialitas, Minuman Artisanal &amp; Kudapan Nusantara
                </div>
                <div style="font-size: 9.5px; color: #444444;">
                    Jl. Senopati No. 48, Kebayoran Baru, Jakarta Selatan 12190 &bull; Telp. (021) 720-4810
                </div>
            </div>
            <div class="text-end" style="font-size: 9.5px; color: #333333;">
                <div><strong>No. Dokumen:</strong> LAP/POS/{{ now()->format('Ymd/His') }}</div>
                <div><strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB</div>
                <div><strong>Halaman:</strong> 1</div>
            </div>
        </div>

        <!-- Judul Dokumen -->
        <div class="judul-laporan">
            <h1>LAPORAN TRANSAKSI PENJUALAN</h1>
            <div style="font-size: 10.5px; color: #333333;">Periode: <strong>{{ $labelPeriode }}</strong></div>
        </div>

        <!-- Metadata Filter -->
        <table class="tabel-meta">
            <tr>
                <td style="width: 110px;"><strong>Kasir Bertugas</strong></td>
                <td style="width: 10px;">:</td>
                <td style="width: 35%;">{{ $kasirDipilih ?? 'Semua Kasir' }}</td>
                <td style="width: 115px;"><strong>Tarif Pajak Sistem</strong></td>
                <td style="width: 10px;">:</td>
                <td>{{ config('pos.pajak') }}% (Otomatis)</td>
            </tr>
            <tr>
                <td><strong>Kata Kunci Cari</strong></td>
                <td>:</td>
                <td>{{ request('kata_kunci', request('invoice')) ?: '-' }}</td>
                <td><strong>Dicetak Oleh</strong></td>
                <td>:</td>
                <td>{{ auth()->user()->nama }} (Administrator)</td>
            </tr>
        </table>

        <!-- Tabel Akuntansi Penjualan Standar -->
        <table class="tabel-pdf">
            <thead>
                <tr>
                    <th class="text-center" style="width: 28px;">No</th>
                    <th style="width: 132px;">Nomor Invoice</th>
                    <th style="width: 96px;">Tanggal &amp; Jam</th>
                    <th style="width: 88px;">Kasir</th>
                    <th>Rincian Item Terjual</th>
                    <th class="text-end" style="width: 82px;">Subtotal</th>
                    <th class="text-end" style="width: 72px;">Diskon</th>
                    <th class="text-end" style="width: 78px;">Pajak (10%)</th>
                    <th class="text-end" style="width: 88px;">Total Bayar</th>
                    <th class="text-end" style="width: 82px;">Tunai</th>
                    <th class="text-end" style="width: 78px;">Kembalian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPenjualan as $i => $trx)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $trx->nomor_invoice }}</td>
                        <td class="angka-tabular">{{ $trx->tanggal_penjualan->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->pengguna->nama ?? '-' }}</td>
                        <td>
                            @foreach($trx->detailPenjualan as $detail)
                                <div>{{ $detail->jumlah }}x {{ $detail->produk->nama_produk ?? '-' }} (@Rp {{ number_format($detail->harga, 0, ',', '.') }})</div>
                            @endforeach
                        </td>
                        <td class="text-end angka-tabular">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                        <td class="text-end angka-tabular">Rp {{ number_format($trx->diskon, 0, ',', '.') }}</td>
                        <td class="text-end angka-tabular">Rp {{ number_format($trx->total_pajak, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold angka-tabular">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-end angka-tabular">Rp {{ number_format($trx->uang_diterima, 0, ',', '.') }}</td>
                        <td class="text-end angka-tabular">Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="text-center py-4">Tidak ada transaksi penjualan pada periode/filter yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-end">TOTAL KESELURUHAN ({{ $totalTransaksi }} NOTA TRANSAKSI)</td>
                    <td class="text-end angka-tabular">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</td>
                    <td class="text-end angka-tabular">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</td>
                    <td class="text-end angka-tabular">Rp {{ number_format($totalPajak, 0, ',', '.') }}</td>
                    <td class="text-end angka-tabular">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>

        <!-- Rekapitulasi Keuangan -->
        <table class="ringkasan-akhir">
            <tr>
                <td>Total Transaksi</td>
                <td class="text-end fw-semibold">{{ $totalTransaksi }} Nota</td>
            </tr>
            <tr>
                <td>Subtotal Penjualan Kotor</td>
                <td class="text-end angka-tabular">Rp {{ number_format($totalSubtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Potongan / Diskon</td>
                <td class="text-end angka-tabular">- Rp {{ number_format($totalDiskon, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Pajak Restoran ({{ config('pos.pajak') }}%)</td>
                <td class="text-end angka-tabular">Rp {{ number_format($totalPajak, 0, ',', '.') }}</td>
            </tr>
            <tr class="total-bersih">
                <td>Total Pendapatan Bersih</td>
                <td class="text-end angka-tabular">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
            </tr>
        </table>

        <!-- Kolom Tanda Tangan Resmi -->
        <div class="d-flex justify-content-between align-items-end pt-2" style="font-size: 10px;">
            <div class="text-center" style="width: 210px;">
                <div>Mengetahui,</div>
                <div>Pemilik / Manajer Kedai</div>
                <div style="height: 52px;"></div>
                <div class="border-top border-dark pt-1">( ________________________ )</div>
            </div>

            <div class="text-center" style="width: 210px;">
                <div>Jakarta Selatan, {{ now()->format('d/m/Y') }}</div>
                <div>Administrator Kedai,</div>
                <div style="height: 52px;"></div>
                <div class="fw-bold border-top border-dark pt-1">{{ auth()->user()->nama }}</div>
            </div>
        </div>
    </div>

</body>
</html>
