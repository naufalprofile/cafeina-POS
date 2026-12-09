@extends('layout.dasbor')

@section('judul', 'Laporan Penjualan — Kafeina')
@section('judul_halaman', 'Laporan Transaksi Penjualan')
@section('subjudul_halaman', 'Rekap transaksi tunai, filter hari/bulan, cetak PDF, ekspor Excel & cetak invoice')

@section('konten')
    <!-- Ringkasan Statistik Ringkas -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <x-kartu-statistik
                label="TOTAL NOTA"
                :nilai="$totalTransaksi . ' Nota'"
                keterangan="Sesuai filter aktif"
                ikon="bi-receipt"
            />
        </div>
        <div class="col-6 col-xl-3">
            <x-kartu-statistik
                label="SUBTOTAL KOTOR"
                :nilai="'Rp ' . number_format($totalSubtotal, 0, ',', '.')"
                :keterangan="'Diskon: Rp ' . number_format($totalDiskon, 0, ',', '.')"
                ikon="bi-calculator"
            />
        </div>
        <div class="col-6 col-xl-3">
            <x-kartu-statistik
                label="TOTAL PAJAK (10%)"
                :nilai="'Rp ' . number_format($totalPajak, 0, ',', '.')"
                keterangan="Otomatis per transaksi"
                ikon="bi-percent"
            />
        </div>
        <div class="col-6 col-xl-3">
            <x-kartu-statistik
                label="TOTAL OMZET BERSIH"
                :nilai="'Rp ' . number_format($totalOmzet, 0, ',', '.')"
                keterangan="Total bayar termasuk pajak"
                ikon="bi-wallet2"
            />
        </div>
    </div>

    <!-- Filter Pencarian Lengkap & Ekspor Laporan -->
    <div class="card-atelier p-3 bg-white mb-3">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 pb-2 mb-3 border-bottom border-soft">
            <div>
                <h6 class="font-serif fw-bold mb-0">Filter Hari, Bulan, Kasir &amp; Pencarian Invoice</h6>
                <span class="text-muted" style="font-size: 0.7rem;">Cetak PDF maupun Excel otomatis mengikuti filter yang sedang aktif.</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.penjualan.pdf', request()->query()) }}"
                   target="_blank"
                   class="btn-luxury-dark btn-luxury-sm">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <span>CETAK PDF</span>
                </a>
                <a href="{{ route('admin.penjualan.excel', request()->query()) }}"
                   class="btn btn-sm btn-success d-inline-flex align-items-center gap-2 fw-semibold px-3 py-2"
                   style="font-size: 0.72rem; letter-spacing: 0.08em; text-transform: uppercase;">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>EXPORT EXCEL</span>
                </a>
            </div>
        </div>

        <form action="{{ route('admin.penjualan') }}" method="GET" id="formFilterPenjualan">
            <div class="row g-2 align-items-end">
                <div class="col-sm-6 col-lg-3">
                    <label for="kata_kunci" class="form-label-atelier">Cari Invoice / Menu / Kasir</label>
                    <input type="text"
                           name="kata_kunci"
                           id="kata_kunci"
                           class="form-control-atelier w-100"
                           value="{{ request('kata_kunci', request('invoice')) }}"
                           placeholder="INV-..., nama menu, kasir">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="bulan" class="form-label-atelier">Filter Bulan</label>
                    <input type="month"
                           name="bulan"
                           id="bulan"
                           class="form-control-atelier w-100"
                           value="{{ request('bulan') }}">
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
                <div class="col-6 col-lg-1">
                    <label for="kasir_id" class="form-label-atelier">Kasir</label>
                    <select name="kasir_id" id="kasir_id" class="form-control-atelier w-100">
                        <option value="">Semua</option>
                        @foreach($daftarKasir as $k)
                            <option value="{{ $k->id }}" {{ request('kasir_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-8 col-lg-1">
                    <label for="urutkan" class="form-label-atelier">Urutkan</label>
                    <select name="urutkan" id="urutkan" class="form-control-atelier w-100">
                        <option value="terbaru" {{ request('urutkan', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="terlama" {{ request('urutkan') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                        <option value="tertinggi" {{ request('urutkan') === 'tertinggi' ? 'selected' : '' }}>Tertinggi</option>
                        <option value="terendah" {{ request('urutkan') === 'terendah' ? 'selected' : '' }}>Terendah</option>
                    </select>
                </div>
                <div class="col-4 col-lg-1 d-grid">
                    <button type="submit" class="btn-atelier-submit" style="padding: 0.52rem 0.5rem;" title="Terapkan Filter">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>

            <!-- Preset Cepat Hari / Bulan & Reset -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-2 border-top border-soft">
                <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="text-muted me-1" style="font-size: 0.68rem;">Preset Cepat:</span>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="presetRentangHari(0)">Hari Ini</button>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="presetRentangHari(7)">7 Hari</button>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="presetBulanIni()">Bulan Ini</button>
                    <button type="button" class="btn btn-sm btn-light border border-soft py-0 px-2" style="font-size: 0.68rem;" onclick="presetTahunIni()">Tahun Ini</button>
                </div>

                @if(request()->hasAny(['kata_kunci', 'invoice', 'bulan', 'tanggal', 'tanggal_mulai', 'tanggal_akhir', 'kasir_id', 'urutkan']))
                    <a href="{{ route('admin.penjualan') }}" class="link-atelier" style="font-size: 0.72rem;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Penjualan Ramping (Pas di Layar Tanpa Geser Samping) -->
    <div class="card-atelier p-3 bg-white">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.77rem;">
                <thead class="table-light text-muted" style="font-size: 0.65rem; text-transform: uppercase;">
                    <tr>
                        <th>Invoice &amp; Waktu</th>
                        <th>Kasir</th>
                        <th>Item Terjual</th>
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
                            <td>{{ $trx->pengguna->nama ?? '-' }}</td>
                            <td>
                                @foreach($trx->detailPenjualan->take(2) as $detail)
                                    <span class="badge bg-card-alt text-dark border border-soft fw-normal me-1 mb-1" style="font-size: 0.64rem;">
                                        {{ $detail->jumlah }}x {{ $detail->produk->nama_produk ?? '-' }}
                                    </span>
                                @endforeach
                                @if($trx->detailPenjualan->count() > 2)
                                    <span class="badge bg-light text-muted border border-soft fw-normal" style="font-size: 0.64rem;">
                                        +{{ $trx->detailPenjualan->count() - 2 }} lagi
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                            <td class="text-end text-muted">Rp {{ number_format($trx->diskon, 0, ',', '.') }}</td>
                            <td class="text-end text-muted">Rp {{ number_format($trx->total_pajak, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-dark">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('admin.penjualan.detail', $trx) }}" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.68rem;" title="Lihat Rincian">
                                        <i class="bi bi-eye"></i>
                                        <span class="d-none d-xl-inline ms-1">Rincian</span>
                                    </a>
                                    <a href="{{ route('admin.penjualan.invoice', $trx) }}" class="btn btn-sm btn-dark py-1 px-2" style="font-size: 0.68rem;" title="Cetak Invoice">
                                        <i class="bi bi-printer"></i>
                                        <span class="ms-1">Invoice</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                Belum ada data transaksi penjualan sesuai filter.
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
    function formatTanggalLokal(tgl) {
        const y = tgl.getFullYear();
        const m = String(tgl.getMonth() + 1).padStart(2, '0');
        const d = String(tgl.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function presetRentangHari(hari) {
        const akhir = new Date();
        const mulai = new Date();
        mulai.setDate(akhir.getDate() - hari);

        document.getElementById('bulan').value = '';
        document.getElementById('tanggal_mulai').value = formatTanggalLokal(mulai);
        document.getElementById('tanggal_akhir').value = formatTanggalLokal(akhir);
        document.getElementById('formFilterPenjualan').submit();
    }

    function presetBulanIni() {
        const sekarang = new Date();
        const ym = `${sekarang.getFullYear()}-${String(sekarang.getMonth() + 1).padStart(2, '0')}`;

        document.getElementById('tanggal_mulai').value = '';
        document.getElementById('tanggal_akhir').value = '';
        document.getElementById('bulan').value = ym;
        document.getElementById('formFilterPenjualan').submit();
    }

    function presetTahunIni() {
        const tahun = new Date().getFullYear();

        document.getElementById('bulan').value = '';
        document.getElementById('tanggal_mulai').value = `${tahun}-01-01`;
        document.getElementById('tanggal_akhir').value = formatTanggalLokal(new Date());
        document.getElementById('formFilterPenjualan').submit();
    }
</script>
@endpush
