@extends('layout.dasbor')

@section('judul', 'Riwayat Transaksi Kasir — Kafeina')
@section('judul_halaman', 'Riwayat Transaksi Saya')
@section('subjudul_halaman', 'Pantau transaksi Anda, cari berdasarkan nomor invoice atau tanggal, lihat detail, dan cetak struk')

@section('konten')
    <!-- Ringkasan Transaksi Hari Ini & Hasil Filter -->
    <div class="row g-3 mb-3">
        <div class="col-sm-4">
            <x-kartu-statistik
                label="TRANSAKSI HARI INI"
                :nilai="$transaksiHariIni . ' Nota'"
                keterangan="Diproses oleh Anda hari ini"
                ikon="bi-bag-check"
            />
        </div>
        <div class="col-sm-4">
            <x-kartu-statistik
                label="TOTAL PENJUALAN HARI INI"
                :nilai="'Rp ' . number_format($totalPenjualanHariIni, 0, ',', '.')"
                keterangan="Sudah termasuk pajak 10%"
                ikon="bi-cash-stack"
            />
        </div>
        <div class="col-sm-4">
            <x-kartu-statistik
                label="HASIL PENCARIAN"
                :nilai="$totalTransaksiFilter . ' Nota'"
                :keterangan="'Total: Rp ' . number_format($totalPenjualanFilter, 0, ',', '.')"
                ikon="bi-funnel"
            />
        </div>
    </div>

    <!-- Bar Pencarian Ramping (Invoice, Tanggal & Pengurutan) -->
    <div class="card-atelier p-3 bg-white mb-3">
        <form action="{{ route('kasir.riwayat') }}" method="GET" id="formCariRiwayat">
            <div class="row g-2 align-items-end">
                <div class="col-sm-6 col-lg-4">
                    <label for="invoice" class="form-label-atelier">Cari No. Invoice / Nama Menu</label>
                    <input type="text"
                           name="invoice"
                           id="invoice"
                           class="form-control-atelier w-100"
                           value="{{ request('invoice') }}"
                           placeholder="Contoh: INV-2026... atau Kopi Susu">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="tanggal_mulai" class="form-label-atelier">Dari Tanggal</label>
                    <input type="date"
                           name="tanggal_mulai"
                           id="tanggal_mulai"
                           class="form-control-atelier w-100"
                           value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="tanggal_akhir" class="form-label-atelier">Sampai Tanggal</label>
                    <input type="date"
                           name="tanggal_akhir"
                           id="tanggal_akhir"
                           class="form-control-atelier w-100"
                           value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-8 col-lg-2">
                    <label for="urutkan" class="form-label-atelier">Urutkan</label>
                    <select name="urutkan" id="urutkan" class="form-control-atelier w-100">
                        <option value="terbaru" {{ request('urutkan', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('urutkan') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="tertinggi" {{ request('urutkan') === 'tertinggi' ? 'selected' : '' }}>Total Tertinggi</option>
                        <option value="terendah" {{ request('urutkan') === 'terendah' ? 'selected' : '' }}>Total Terendah</option>
                    </select>
                </div>
                <div class="col-4 col-lg-2 d-flex gap-1">
                    <button type="submit" class="btn-atelier-submit" style="padding: 0.52rem 0.75rem;">
                        <i class="bi bi-search"></i>
                        <span>Cari</span>
                    </button>
                </div>
            </div>

            <!-- Tombol Preset Tanggal & Reset -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-2 border-top border-soft">
                <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="text-muted me-1" style="font-size: 0.68rem;">Cepat:</span>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="filterTanggalCepat(0)">Hari Ini</button>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="filterTanggalCepat(7)">7 Hari</button>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="filterBulanIni()">Bulan Ini</button>
                </div>

                @if(request()->hasAny(['invoice', 'tanggal_mulai', 'tanggal_akhir', 'urutkan']))
                    <a href="{{ route('kasir.riwayat') }}" class="link-atelier" style="font-size: 0.72rem;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Pencarian
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Transaksi Kasir (Pas di Layar Tanpa Geser Samping) -->
    <div class="card-atelier p-3 bg-white">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.77rem;">
                <thead class="table-light text-muted" style="font-size: 0.65rem; text-transform: uppercase;">
                    <tr>
                        <th>Invoice &amp; Waktu</th>
                        <th>Item Dibeli</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Diskon</th>
                        <th class="text-end">Pajak</th>
                        <th class="text-end">Total Bayar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarPenjualan as $trx)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 0.75rem;">{{ $trx->nomor_invoice }}</div>
                                <div class="text-muted" style="font-size: 0.68rem;">{{ $trx->tanggal_penjualan->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>
                                @foreach($trx->detailPenjualan->take(2) as $detail)
                                    <span class="badge bg-card-alt text-dark border border-soft fw-normal me-1 mb-1" style="font-size: 0.64rem;">
                                        {{ $detail->jumlah }}x {{ $detail->produk->nama_produk ?? '-' }}
                                    </span>
                                @endforeach
                                @if($trx->detailPenjualan->count() > 2)
                                    <span class="badge bg-light text-muted border border-soft fw-normal" style="font-size: 0.64rem;">
                                        +{{ $trx->detailPenjualan->count() - 2 }} lainnya
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                            <td class="text-end text-muted">Rp {{ number_format($trx->diskon, 0, ',', '.') }}</td>
                            <td class="text-end text-muted">Rp {{ number_format($trx->total_pajak, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-dark">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('kasir.detail', $trx) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.68rem;" title="Lihat Detail Transaksi">
                                        <i class="bi bi-eye"></i>
                                        <span class="ms-1">Detail</span>
                                    </a>
                                    <a href="{{ route('kasir.struk', $trx) }}" class="btn btn-sm btn-dark py-1 px-2" style="font-size: 0.68rem;" title="Cetak Struk">
                                        <i class="bi bi-printer"></i>
                                        <span class="ms-1">Cetak Struk</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                Tidak ada riwayat transaksi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $daftarPenjualan->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

@push('skrip')
<script>
    function formatTanggalIso(tgl) {
        const y = tgl.getFullYear();
        const m = String(tgl.getMonth() + 1).padStart(2, '0');
        const d = String(tgl.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function filterTanggalCepat(hari) {
        const akhir = new Date();
        const mulai = new Date();
        mulai.setDate(akhir.getDate() - hari);

        document.getElementById('tanggal_mulai').value = formatTanggalIso(mulai);
        document.getElementById('tanggal_akhir').value = formatTanggalIso(akhir);
        document.getElementById('formCariRiwayat').submit();
    }

    function filterBulanIni() {
        const sekarang = new Date();
        const awalBulan = new Date(sekarang.getFullYear(), sekarang.getMonth(), 1);

        document.getElementById('tanggal_mulai').value = formatTanggalIso(awalBulan);
        document.getElementById('tanggal_akhir').value = formatTanggalIso(sekarang);
        document.getElementById('formCariRiwayat').submit();
    }
</script>
@endpush
