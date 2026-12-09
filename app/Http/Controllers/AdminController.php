<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use App\Services\EksporLaporanPenjualanExcel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman ringkasan dasbor administrator.
     */
    public function dasbor(): View
    {
        $totalPendapatan = (float) Penjualan::sum('total_bayar');
        $pendapatanHariIni = (float) Penjualan::whereDate('tanggal_penjualan', today())->sum('total_bayar');
        $totalTransaksi = Penjualan::count();
        $totalProduk = Produk::count();
        $totalProdukAktif = Produk::where('status', 'aktif')->count();
        $totalKategori = Kategori::count();
        $totalPengguna = Pengguna::count();
        $tarifPajak = config('pos.pajak');

        $produkStokMenipis = Produk::with('kategori')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $penjualanTerbaru = Penjualan::with('pengguna')
            ->latest('tanggal_penjualan')
            ->take(5)
            ->get();

        $riwayatStokTerbaru = RiwayatStok::with(['produk', 'pengguna'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dasbor', compact(
            'totalPendapatan',
            'pendapatanHariIni',
            'totalTransaksi',
            'totalProduk',
            'totalProdukAktif',
            'totalKategori',
            'totalPengguna',
            'tarifPajak',
            'produkStokMenipis',
            'penjualanTerbaru',
            'riwayatStokTerbaru'
        ));
    }

    /**
     * Tampilkan halaman kelola kategori menu.
     */
    public function kategori(): View
    {
        $daftarKategori = Kategori::withCount('produk')->orderBy('nama_kategori')->get();

        return view('admin.kategori', compact('daftarKategori'));
    }

    /**
     * Simpan kategori baru.
     */
    public function simpanKategori(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori ini sudah tersedia.',
        ]);

        Kategori::create($validated);

        return back()->with('pesan_sukses', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data kategori.
     */
    public function perbaruiKategori(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori', 'nama_kategori')->ignore($kategori->id)],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori ini sudah digunakan.',
        ]);

        $kategori->update($validated);

        return back()->with('pesan_sukses', "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.");
    }

    /**
     * Hapus kategori jika belum memiliki produk.
     */
    public function hapusKategori(Kategori $kategori): RedirectResponse
    {
        if ($kategori->produk()->exists()) {
            return back()->with('pesan_error', "Kategori \"{$kategori->nama_kategori}\" masih memiliki menu terdaftar sehingga tidak dapat dihapus.");
        }

        $kategori->delete();

        return back()->with('pesan_sukses', 'Kategori berhasil dihapus.');
    }

    /**
     * Tampilkan halaman kelola produk & stok menu kedai.
     */
    public function produk(Request $request): View
    {
        $daftarKategori = Kategori::orderBy('nama_kategori')->get();

        $query = Produk::with('kategori')
            ->orderBy('kategori_id')
            ->orderBy('nama_produk');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->integer('kategori_id'));
        }

        if ($request->filled('cari')) {
            $kataKunci = trim($request->string('cari')->toString());
            $query->where('nama_produk', 'like', "%{$kataKunci}%");
        }

        $daftarProduk = $query->get();

        return view('admin.produk', compact('daftarProduk', 'daftarKategori'));
    }

    /**
     * Simpan menu produk baru beserta pencatatan stok awal.
     */
    public function simpanProduk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150', 'unique:produk,nama_produk'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:aktif,tidak aktif'],
        ], [
            'nama_produk.unique' => 'Nama produk sudah terdaftar.',
        ]);

        DB::transaction(function () use ($validated): void {
            $produk = Produk::create($validated);

            if ($produk->stok > 0) {
                RiwayatStok::create([
                    'produk_id' => $produk->id,
                    'pengguna_id' => Auth::id(),
                    'penjualan_id' => null,
                    'jenis' => 'masuk',
                    'jumlah' => $produk->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $produk->stok,
                    'keterangan' => 'Stok awal produk baru oleh admin',
                ]);
            }
        });

        return back()->with('pesan_sukses', 'Menu produk baru berhasil disimpan.');
    }

    /**
     * Perbarui informasi menu produk.
     */
    public function perbaruiProduk(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150', Rule::unique('produk', 'nama_produk')->ignore($produk->id)],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:aktif,tidak aktif'],
        ]);

        $produk->update($validated);

        return back()->with('pesan_sukses', "Data produk \"{$produk->nama_produk}\" berhasil diperbarui.");
    }

    /**
     * Penyesuaian stok masuk/keluar produk dengan audit ke tabel riwayat_stok.
     */
    public function sesuaikanStok(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        $gagal = false;

        DB::transaction(function () use ($validated, $produk, &$gagal): void {
            $produkTerkunci = Produk::where('id', $produk->id)->lockForUpdate()->firstOrFail();
            $stokSebelum = $produkTerkunci->stok;
            $jumlah = (int) $validated['jumlah'];

            if ($validated['jenis'] === 'keluar' && $jumlah > $stokSebelum) {
                $gagal = true;

                return;
            }

            $stokSesudah = $validated['jenis'] === 'masuk'
                ? $stokSebelum + $jumlah
                : $stokSebelum - $jumlah;

            $produkTerkunci->update(['stok' => $stokSesudah]);

            RiwayatStok::create([
                'produk_id' => $produkTerkunci->id,
                'pengguna_id' => Auth::id(),
                'penjualan_id' => null,
                'jenis' => $validated['jenis'],
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => trim($validated['keterangan']),
            ]);
        });

        if ($gagal) {
            return back()->with('pesan_error', "Pengurangan stok gagal: jumlah keluar melebihi sisa stok ({$produk->stok}).");
        }

        return back()->with('pesan_sukses', "Stok \"{$produk->nama_produk}\" berhasil diperbarui dan dicatat.");
    }

    /**
     * Hapus menu produk jika belum pernah tercatat pada transaksi penjualan.
     */
    public function hapusProduk(Produk $produk): RedirectResponse
    {
        if ($produk->detailPenjualan()->exists()) {
            return back()->with('pesan_error', "Produk \"{$produk->nama_produk}\" memiliki riwayat transaksi. Ubah status menjadi \"tidak aktif\" jika tidak lagi dijual.");
        }

        $produk->delete();

        return back()->with('pesan_sukses', 'Produk berhasil dihapus.');
    }

    /**
     * Tampilkan laporan seluruh transaksi penjualan dengan filter lengkap (hari, bulan, rentang tanggal, kasir, kata kunci).
     */
    public function penjualan(Request $request): View
    {
        $query = $this->queryPenjualanTerfilter($request);

        $ringkasanQuery = clone $query;
        $totalTransaksi = $ringkasanQuery->count();
        $totalSubtotal = (float) $ringkasanQuery->sum('subtotal');
        $totalOmzet = (float) $ringkasanQuery->sum('total_bayar');
        $totalPajak = (float) $ringkasanQuery->sum('total_pajak');
        $totalDiskon = (float) $ringkasanQuery->sum('diskon');

        $daftarPenjualan = $query->paginate(12)->withQueryString();
        $daftarKasir = Pengguna::where('peran', 'kasir')->orderBy('nama')->get();

        return view('admin.penjualan', compact(
            'daftarPenjualan',
            'daftarKasir',
            'totalTransaksi',
            'totalSubtotal',
            'totalOmzet',
            'totalPajak',
            'totalDiskon'
        ));
    }

    /**
     * Tampilkan dokumen laporan penjualan siap cetak PDF (A4) sesuai filter aktif.
     */
    public function cetakLaporanPdf(Request $request): View
    {
        $daftarPenjualan = $this->queryPenjualanTerfilter($request)->get();

        $totalTransaksi = $daftarPenjualan->count();
        $totalSubtotal = (float) $daftarPenjualan->sum('subtotal');
        $totalDiskon = (float) $daftarPenjualan->sum('diskon');
        $totalPajak = (float) $daftarPenjualan->sum('total_pajak');
        $totalOmzet = (float) $daftarPenjualan->sum('total_bayar');
        $labelPeriode = $this->labelPeriodeFilter($request);
        $kasirDipilih = $request->filled('kasir_id')
            ? Pengguna::find($request->integer('kasir_id'))?->nama
            : null;

        return view('admin.penjualan-pdf', compact(
            'daftarPenjualan',
            'totalTransaksi',
            'totalSubtotal',
            'totalDiskon',
            'totalPajak',
            'totalOmzet',
            'labelPeriode',
            'kasirDipilih'
        ));
    }

    /**
     * Unduh laporan penjualan format Microsoft Excel (.xls SpreadsheetML) sesuai filter aktif.
     */
    public function cetakLaporanExcel(Request $request, EksporLaporanPenjualanExcel $eksportir): HttpResponse
    {
        $daftarPenjualan = $this->queryPenjualanTerfilter($request)->get();
        $labelPeriode = $this->labelPeriodeFilter($request);
        $namaPencetak = Auth::user()->nama ?? 'Administrator';

        $xmlKonten = $eksportir->bangunXml($daftarPenjualan, $labelPeriode, $namaPencetak);
        $namaFile = 'laporan-penjualan-kafeina-'.now()->format('Ymd-His').'.xls';

        return response($xmlKonten, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    /**
     * Tampilkan rincian transaksi penjualan.
     */
    public function detailPenjualan(Penjualan $penjualan): View
    {
        $penjualan->load(['pengguna', 'detailPenjualan.produk.kategori']);

        return view('admin.detail-penjualan', compact('penjualan'));
    }

    /**
     * Tampilkan dokumen invoice / struk siap cetak untuk satu transaksi.
     */
    public function cetakInvoice(Penjualan $penjualan): View
    {
        $penjualan->load(['pengguna', 'detailPenjualan.produk']);

        return view('admin.invoice', compact('penjualan'));
    }

    /**
     * Kueri laporan penjualan reusable yang mendukung filter hari, bulan, rentang tanggal, kasir, kata kunci, dan urutan.
     */
    private function queryPenjualanTerfilter(Request $request): Builder
    {
        $query = Penjualan::with(['pengguna', 'detailPenjualan.produk']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_penjualan', $request->string('tanggal')->toString());
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_penjualan', '>=', $request->string('tanggal_mulai')->toString());
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_penjualan', '<=', $request->string('tanggal_akhir')->toString());
        }

        if ($request->filled('bulan')) {
            $bulanRaw = $request->string('bulan')->toString();
            if (preg_match('/^(\d{4})-(\d{2})$/', $bulanRaw, $pecahan)) {
                $query->whereYear('tanggal_penjualan', (int) $pecahan[1])
                    ->whereMonth('tanggal_penjualan', (int) $pecahan[2]);
            }
        }

        if ($request->filled('kasir_id')) {
            $query->where('pengguna_id', $request->integer('kasir_id'));
        }

        $kataKunci = trim($request->string('kata_kunci')->toString() ?: $request->string('invoice')->toString());
        if ($kataKunci !== '') {
            $query->where(function (Builder $sub) use ($kataKunci): void {
                $sub->where('nomor_invoice', 'like', "%{$kataKunci}%")
                    ->orWhereHas('pengguna', function (Builder $qPengguna) use ($kataKunci): void {
                        $qPengguna->where('nama', 'like', "%{$kataKunci}%");
                    })
                    ->orWhereHas('detailPenjualan.produk', function (Builder $qProduk) use ($kataKunci): void {
                        $qProduk->where('nama_produk', 'like', "%{$kataKunci}%");
                    });
            });
        }

        $urutkan = $request->string('urutkan', 'terbaru')->toString();
        match ($urutkan) {
            'terlama' => $query->oldest('tanggal_penjualan'),
            'tertinggi' => $query->orderByDesc('total_bayar'),
            'terendah' => $query->orderBy('total_bayar'),
            default => $query->latest('tanggal_penjualan'),
        };

        return $query;
    }

    /**
     * Format label periode yang terbaca manusia untuk header PDF dan Excel.
     */
    private function labelPeriodeFilter(Request $request): string
    {
        if ($request->filled('tanggal')) {
            return 'Tanggal '.Carbon::parse($request->string('tanggal')->toString())->format('d/m/Y');
        }

        if ($request->filled('bulan')) {
            $bulanRaw = $request->string('bulan')->toString();
            if (preg_match('/^(\d{4})-(\d{2})$/', $bulanRaw)) {
                return 'Bulan '.Carbon::createFromFormat('Y-m', $bulanRaw)->translatedFormat('F Y');
            }
        }

        if ($request->filled('tanggal_mulai') || $request->filled('tanggal_akhir')) {
            $mulai = $request->filled('tanggal_mulai')
                ? Carbon::parse($request->string('tanggal_mulai')->toString())->format('d/m/Y')
                : 'Awal';
            $akhir = $request->filled('tanggal_akhir')
                ? Carbon::parse($request->string('tanggal_akhir')->toString())->format('d/m/Y')
                : 'Sekarang';

            return "{$mulai} s/d {$akhir}";
        }

        return 'Semua Periode';
    }

    /**
     * Tampilkan seluruh riwayat mutasi stok masuk & keluar.
     */
    public function riwayatStok(Request $request): View
    {
        $query = RiwayatStok::with(['produk', 'pengguna', 'penjualan'])->latest('id');

        if ($request->filled('jenis') && in_array($request->string('jenis')->toString(), ['masuk', 'keluar'], true)) {
            $query->where('jenis', $request->string('jenis')->toString());
        }

        $daftarRiwayat = $query->paginate(15)->withQueryString();

        return view('admin.riwayat-stok', compact('daftarRiwayat'));
    }

    /**
     * Tampilkan daftar pengguna admin dan kasir.
     */
    public function pengguna(): View
    {
        $daftarPengguna = Pengguna::orderBy('peran')->orderBy('nama')->get();

        return view('admin.pengguna', compact('daftarPengguna'));
    }

    /**
     * Tambah akun staf baru dari dasbor admin.
     */
    public function simpanPengguna(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/', 'unique:pengguna,nama'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:pengguna,email'],
            'peran' => ['required', 'in:admin,kasir'],
            'kata_sandi' => ['required', 'string', 'min:8'],
        ], [
            'nama.regex' => 'Nama pengguna hanya boleh berupa huruf, tanpa angka atau simbol.',
            'nama.unique' => 'Nama pengguna ini sudah digunakan.',
            'email.unique' => 'Email ini sudah terdaftar.',
        ]);

        Pengguna::create([
            'nama' => trim($validated['nama']),
            'email' => strtolower(trim($validated['email'])),
            'peran' => $validated['peran'],
            'kata_sandi' => $validated['kata_sandi'],
        ]);

        return back()->with('pesan_sukses', 'Akun pengguna baru berhasil ditambahkan.');
    }

    /**
     * Hapus akun pengguna selain akun sendiri.
     */
    public function hapusPengguna(Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->id === Auth::id()) {
            return back()->with('pesan_error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        if ($pengguna->penjualan()->exists()) {
            return back()->with('pesan_error', "Akun \"{$pengguna->nama}\" memiliki riwayat transaksi penjualan sehingga tidak dapat dihapus.");
        }

        $pengguna->delete();

        return back()->with('pesan_sukses', 'Akun pengguna berhasil dihapus.');
    }
}
