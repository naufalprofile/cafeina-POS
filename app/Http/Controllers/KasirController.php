<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KasirController extends Controller
{
    /**
     * Tampilkan terminal transaksi kasir POS.
     */
    public function dasbor(): View
    {
        $daftarKategori = Kategori::orderBy('nama_kategori')->get();
        $daftarProduk = Produk::with('kategori')
            ->where('status', 'aktif')
            ->orderBy('kategori_id')
            ->orderBy('nama_produk')
            ->get();

        $tarifPajak = (float) config('pos.pajak');

        $transaksiHariIni = Penjualan::where('pengguna_id', Auth::id())
            ->whereDate('tanggal_penjualan', today())
            ->count();

        $omzetHariIni = (float) Penjualan::where('pengguna_id', Auth::id())
            ->whereDate('tanggal_penjualan', today())
            ->sum('total_bayar');

        return view('kasir.dasbor', compact(
            'daftarKategori',
            'daftarProduk',
            'tarifPajak',
            'transaksiHariIni',
            'omzetHariIni'
        ));
    }

    /**
     * Proses transaksi pembayaran tunai kasir dengan pajak otomatis 10% dari config/pos.php.
     */
    public function prosesTransaksi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'integer', 'exists:produk,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'uang_diterima' => ['required', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Keranjang masih kosong. Pilih minimal satu menu sebelum checkout.',
            'items.min' => 'Keranjang masih kosong. Pilih minimal satu menu sebelum checkout.',
            'uang_diterima.required' => 'Nominal uang tunai dari pelanggan wajib diisi.',
        ]);

        // Gabungkan jumlah jika ada produk_id ganda
        $itemGabungan = [];
        foreach ($validated['items'] as $item) {
            $produkId = (int) $item['produk_id'];
            $itemGabungan[$produkId] = ($itemGabungan[$produkId] ?? 0) + (int) $item['jumlah'];
        }

        $penjualanBaru = DB::transaction(function () use ($itemGabungan, $validated): Penjualan {
            $produkTerkunci = Produk::whereIn('id', array_keys($itemGabungan))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $rincianUntukDisimpan = [];

            foreach ($itemGabungan as $produkId => $jumlah) {
                $produk = $produkTerkunci->get($produkId);

                if (! $produk || $produk->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk tidak tersedia atau berstatus tidak aktif.',
                    ]);
                }

                if ($produk->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'items' => "Stok \"{$produk->nama_produk}\" tidak mencukupi (tersisa {$produk->stok}).",
                    ]);
                }

                $hargaSatuan = (float) $produk->harga;
                $subtotalBaris = $hargaSatuan * $jumlah;
                $subtotal += $subtotalBaris;

                $rincianUntukDisimpan[] = [
                    'produk' => $produk,
                    'jumlah' => $jumlah,
                    'harga' => $hargaSatuan,
                    'subtotal' => $subtotalBaris,
                ];
            }

            $diskon = (float) ($validated['diskon'] ?? 0);
            if ($diskon > $subtotal) {
                throw ValidationException::withMessages([
                    'diskon' => 'Nominal diskon tidak boleh melebihi subtotal transaksi.',
                ]);
            }

            $persentasePajak = (float) config('pos.pajak');
            $totalPajak = ($subtotal - $diskon) * ($persentasePajak / 100);
            $totalBayar = ($subtotal - $diskon) + $totalPajak;
            $uangDiterima = (float) $validated['uang_diterima'];

            if ($uangDiterima < $totalBayar) {
                throw ValidationException::withMessages([
                    'uang_diterima' => 'Uang tunai yang diterima kurang dari total tagihan (Rp '.number_format($totalBayar, 0, ',', '.').').',
                ]);
            }

            $kembalian = $uangDiterima - $totalBayar;
            $nomorInvoice = 'INV-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4));

            $penjualan = Penjualan::create([
                'pengguna_id' => Auth::id(),
                'nomor_invoice' => $nomorInvoice,
                'tanggal_penjualan' => now(),
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'persentase_pajak' => $persentasePajak,
                'total_pajak' => $totalPajak,
                'total_bayar' => $totalBayar,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
            ]);

            foreach ($rincianUntukDisimpan as $rincian) {
                /** @var Produk $produk */
                $produk = $rincian['produk'];
                $stokSebelum = $produk->stok;
                $stokSesudah = $stokSebelum - $rincian['jumlah'];

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $rincian['jumlah'],
                    'harga' => $rincian['harga'],
                    'subtotal' => $rincian['subtotal'],
                ]);

                $produk->update(['stok' => $stokSesudah]);

                RiwayatStok::create([
                    'produk_id' => $produk->id,
                    'pengguna_id' => Auth::id(),
                    'penjualan_id' => $penjualan->id,
                    'jenis' => 'keluar',
                    'jumlah' => $rincian['jumlah'],
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => "Penjualan kasir #{$nomorInvoice}",
                ]);
            }

            return $penjualan;
        });

        return redirect()->route('kasir.struk', $penjualanBaru)
            ->with('pesan_sukses', "Transaksi {$penjualanBaru->nomor_invoice} berhasil diproses! Silakan cetak struk pelanggan.");
    }

    /**
     * Tampilkan halaman detail transaksi milik kasir yang sedang bertugas.
     */
    public function detail(Penjualan $penjualan): View
    {
        if ($penjualan->pengguna_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat melihat detail transaksi Anda sendiri.');
        }

        $penjualan->load(['pengguna', 'detailPenjualan.produk.kategori']);

        return view('kasir.detail', compact('penjualan'));
    }

    /**
     * Tampilkan struk transaksi pembayaran kasir yang siap cetak.
     */
    public function struk(Penjualan $penjualan): View
    {
        if ($penjualan->pengguna_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat mencetak struk transaksi Anda sendiri.');
        }

        $penjualan->load(['pengguna', 'detailPenjualan.produk']);

        return view('kasir.struk', compact('penjualan'));
    }

    /**
     * Tampilkan daftar riwayat transaksi milik kasir dengan pencarian invoice, tanggal, dan ringkasan hari ini.
     */
    public function riwayat(Request $request): View
    {
        $kasirId = Auth::id();

        $transaksiHariIni = Penjualan::where('pengguna_id', $kasirId)
            ->whereDate('tanggal_penjualan', today())
            ->count();

        $totalPenjualanHariIni = (float) Penjualan::where('pengguna_id', $kasirId)
            ->whereDate('tanggal_penjualan', today())
            ->sum('total_bayar');

        $query = Penjualan::with(['detailPenjualan.produk'])
            ->where('pengguna_id', $kasirId);

        if ($request->filled('invoice')) {
            $kata = trim($request->string('invoice')->toString());
            $query->where(function (Builder $sub) use ($kata): void {
                $sub->where('nomor_invoice', 'like', "%{$kata}%")
                    ->orWhereHas('detailPenjualan.produk', function (Builder $qProduk) use ($kata): void {
                        $qProduk->where('nama_produk', 'like', "%{$kata}%");
                    });
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_penjualan', '>=', $request->string('tanggal_mulai')->toString());
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_penjualan', '<=', $request->string('tanggal_akhir')->toString());
        }

        $urutkan = $request->string('urutkan', 'terbaru')->toString();
        match ($urutkan) {
            'terlama' => $query->oldest('tanggal_penjualan'),
            'tertinggi' => $query->orderByDesc('total_bayar'),
            'terendah' => $query->orderBy('total_bayar'),
            default => $query->latest('tanggal_penjualan'),
        };

        $ringkasanFilter = clone $query;
        $totalTransaksiFilter = $ringkasanFilter->count();
        $totalPenjualanFilter = (float) $ringkasanFilter->sum('total_bayar');

        $daftarPenjualan = $query->paginate(10)->withQueryString();

        return view('kasir.riwayat', compact(
            'daftarPenjualan',
            'transaksiHariIni',
            'totalPenjualanHariIni',
            'totalTransaksiFilter',
            'totalPenjualanFilter'
        ));
    }

    /**
     * Tampilkan halaman profil kasir (hanya ubah nama, email, dan kata sandi dengan verifikasi sandi lama).
     */
    public function profil(): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();

        return view('kasir.profil', compact('pengguna'));
    }

    /**
     * Perbarui nama lengkap dan alamat email kasir (peran tetap terkunci sebagai kasir).
     */
    public function perbaruiProfil(Request $request): RedirectResponse
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s]+$/',
                Rule::unique('pengguna', 'nama')->ignore($pengguna->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('pengguna', 'email')->ignore($pengguna->id),
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.regex' => 'Nama lengkap hanya boleh berupa huruf, tanpa angka atau simbol.',
            'nama.unique' => 'Nama lengkap ini sudah digunakan oleh pengguna lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh pengguna lain.',
        ]);

        // Pastikan hanya nama dan email yang diperbarui (kasir tidak boleh mengubah peran/hak akses)
        $pengguna->update([
            'nama' => trim($validated['nama']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        return back()->with('pesan_sukses', 'Profil kasir (nama & alamat email) berhasil diperbarui.');
    }

    /**
     * Ganti kata sandi kasir dengan verifikasi wajib kata sandi lama.
     */
    public function perbaruiKataSandi(Request $request): RedirectResponse
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();

        $validated = $request->validate([
            'kata_sandi_lama' => ['required', 'string'],
            'kata_sandi_baru' => ['required', 'string', 'min:8', 'confirmed', 'different:kata_sandi_lama'],
        ], [
            'kata_sandi_lama.required' => 'Kata sandi lama wajib diisi untuk verifikasi.',
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min' => 'Kata sandi baru minimal berjumlah 8 karakter.',
            'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'kata_sandi_baru.different' => 'Kata sandi baru tidak boleh sama dengan kata sandi lama.',
        ]);

        if (! Hash::check($validated['kata_sandi_lama'], $pengguna->kata_sandi)) {
            return back()->withErrors([
                'kata_sandi_lama' => 'Kata sandi lama yang Anda masukkan tidak sesuai.',
            ]);
        }

        $pengguna->update([
            'kata_sandi' => $validated['kata_sandi_baru'],
        ]);

        return back()->with('pesan_sukses', 'Kata sandi Anda berhasil diperbarui.');
    }
}
