<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DasborPosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_admin_dapat_mengakses_seluruh_menu_dasbor_tanpa_beranda_katalog(): void
    {
        $admin = Pengguna::where('peran', 'admin')->first();

        $this->actingAs($admin)->get('/admin/dasbor')
            ->assertStatus(200)
            ->assertSee('Ringkasan Kedai')
            ->assertDontSee('Beranda Katalog');
        $this->actingAs($admin)->get('/admin/kategori')
            ->assertStatus(200)
            ->assertSee('Kategori Menu')
            ->assertSee('modalKonfirmasiHapus')
            ->assertSee('wadahToastAtelier')
            ->assertDontSee('confirm(', false);
        $this->actingAs($admin)->get('/admin/produk')
            ->assertStatus(200)
            ->assertSee('Produk & Manajemen Stok')
            ->assertSee('modalKonfirmasiHapus')
            ->assertDontSee('confirm(', false);
        $this->actingAs($admin)->get('/admin/penjualan')->assertStatus(200)->assertSee('Laporan Transaksi Penjualan');
        $this->actingAs($admin)->get('/admin/riwayat-stok')->assertStatus(200)->assertSee('Riwayat Pergerakan Stok');
        $this->actingAs($admin)->get('/admin/pengguna')
            ->assertStatus(200)
            ->assertSee('Kelola Pengguna Staf')
            ->assertSee('modalKonfirmasiHapus')
            ->assertDontSee('confirm(', false);
    }

    public function test_admin_dapat_filter_laporan_penjualan_cetak_pdf_excel_dan_invoice(): void
    {
        $admin = Pengguna::where('peran', 'admin')->first();
        $kasir = Pengguna::where('peran', 'kasir')->first();
        $produk = Produk::where('nama_produk', 'Kopi Susu Gula Aren')->first();

        $this->actingAs($kasir)->post('/kasir/transaksi', [
            'items' => [['produk_id' => $produk->id, 'jumlah' => 2]],
            'diskon' => 0,
            'uang_diterima' => 50000,
        ]);

        $penjualan = Penjualan::latest('id')->first();
        $bulanIni = now()->format('Y-m');
        $hariIni = now()->format('Y-m-d');

        // Filter laporan admin by bulan, tanggal, kasir, kata kunci
        $laporan = $this->actingAs($admin)->get("/admin/penjualan?bulan={$bulanIni}&tanggal_mulai={$hariIni}&kasir_id={$kasir->id}&kata_kunci={$penjualan->nomor_invoice}");
        $laporan->assertStatus(200);
        $laporan->assertSee($penjualan->nomor_invoice);
        $laporan->assertSee('CETAK PDF');
        $laporan->assertSee('EXPORT EXCEL');

        // Cetak PDF standar dokumen A4
        $this->actingAs($admin)->get("/admin/penjualan/cetak-pdf?bulan={$bulanIni}")
            ->assertStatus(200)
            ->assertSee('kertas-a4')
            ->assertSee('LAPORAN TRANSAKSI PENJUALAN')
            ->assertSee($penjualan->nomor_invoice);

        // Export Excel (.xls SpreadsheetML)
        $excel = $this->actingAs($admin)->get("/admin/penjualan/cetak-excel?bulan={$bulanIni}");
        $excel->assertStatus(200);
        $excel->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8');
        $excel->assertSee($penjualan->nomor_invoice, false);
        $excel->assertSee('Kopi Susu Gula Aren', false);

        // Cetak Invoice realistis mandiri oleh Admin (tanpa sidebar dasbor, langsung kertas struk termal)
        $this->actingAs($admin)->get("/admin/penjualan/{$penjualan->id}/invoice")
            ->assertStatus(200)
            ->assertSee('struk-termal')
            ->assertSee('struk-barcode')
            ->assertSee('KAFEINA')
            ->assertDontSee('KAFEINA ATELIER')
            ->assertSee($penjualan->nomor_invoice)
            ->assertSee('TOTAL BAYAR')
            ->assertDontSee('dasbor-sidebar');

        // Kasir tidak boleh akses rute ekspor admin
        $this->actingAs($kasir)->get('/admin/penjualan/cetak-pdf')->assertRedirect('/kasir/dasbor');
        $this->actingAs($kasir)->get('/admin/penjualan/cetak-excel')->assertRedirect('/kasir/dasbor');
    }

    public function test_admin_dapat_menambah_produk_dan_menyesuaikan_stok_dengan_riwayat(): void
    {
        $admin = Pengguna::where('peran', 'admin')->first();
        $kategori = Kategori::first();

        $this->actingAs($admin)->post('/admin/produk', [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Kopi Tubruk Nusantara',
            'harga' => 15000,
            'stok' => 20,
            'stok_minimum' => 5,
            'satuan' => 'gelas',
            'status' => 'aktif',
        ])->assertRedirect();

        $produk = Produk::where('nama_produk', 'Kopi Tubruk Nusantara')->first();
        $this->assertNotNull($produk);
        $this->assertEquals(20, $produk->stok);

        $this->actingAs($admin)->post("/admin/produk/{$produk->id}/stok", [
            'jenis' => 'masuk',
            'jumlah' => 10,
            'keterangan' => 'Restok harian pagi',
        ])->assertRedirect();

        $produk->refresh();
        $this->assertEquals(30, $produk->stok);

        $this->assertDatabaseHas('riwayat_stok', [
            'produk_id' => $produk->id,
            'jenis' => 'masuk',
            'jumlah' => 10,
            'stok_sebelum' => 20,
            'stok_sesudah' => 30,
            'keterangan' => 'Restok harian pagi',
        ]);
    }

    public function test_kasir_dapat_melakukan_transaksi_melihat_riwayat_detail_dan_struk_realistis(): void
    {
        $kasir = Pengguna::where('peran', 'kasir')->first();
        $produk = Produk::where('nama_produk', 'Kopi Susu Gula Aren')->first();
        $stokAwal = $produk->stok;

        // 2 x 18.000 = 36.000; diskon 0; pajak 10% = 3.600; total = 39.600; bayar = 50.000; kembalian = 10.400
        $response = $this->actingAs($kasir)->post('/kasir/transaksi', [
            'items' => [
                [
                    'produk_id' => $produk->id,
                    'jumlah' => 2,
                ],
            ],
            'diskon' => 0,
            'uang_diterima' => 50000,
        ]);

        $penjualan = Penjualan::latest('id')->first();
        $this->assertNotNull($penjualan);
        $response->assertRedirect("/kasir/transaksi/{$penjualan->id}/struk");

        $this->assertEquals(36000.00, (float) $penjualan->subtotal);
        $this->assertEquals(10.00, (float) $penjualan->persentase_pajak);
        $this->assertEquals(3600.00, (float) $penjualan->total_pajak);
        $this->assertEquals(39600.00, (float) $penjualan->total_bayar);
        $this->assertEquals(10400.00, (float) $penjualan->kembalian);

        $produk->refresh();
        $this->assertEquals($stokAwal - 2, $produk->stok);

        // Terminal kasir menampilkan foto lokal per kategori & sidebar memakai Profil Saya (tanpa Cetak Laporan & Beranda Katalog)
        $dasborKasir = $this->actingAs($kasir)->get('/kasir/dasbor');
        $dasborKasir->assertStatus(200);
        $dasborKasir->assertSee('wadahToastAtelier');
        $dasborKasir->assertDontSee('alert(', false);
        $dasborKasir->assertSee('aset/gambar/kopi/kopi-susu-gula-aren.jpg');
        $dasborKasir->assertSee('aset/gambar/non-kopi/ceremonial-matcha-latte.jpg');
        $dasborKasir->assertSee('aset/gambar/makanan/croissant-butter-cokelat.jpg');
        $dasborKasir->assertSee('Profil Saya');
        $dasborKasir->assertDontSee('Cetak Laporan');
        $dasborKasir->assertDontSee('Beranda Katalog');

        // Rute cetak laporan kasir sudah dihapus
        $this->actingAs($kasir)->get('/kasir/laporan')->assertStatus(404);

        // Riwayat transaksi lengkap dengan search invoice & tanggal + ringkasan hari ini
        $riwayat = $this->actingAs($kasir)->get('/kasir/riwayat?invoice='.$penjualan->nomor_invoice.'&tanggal_mulai='.now()->format('Y-m-d'));
        $riwayat->assertStatus(200);
        $riwayat->assertSee('TRANSAKSI HARI INI');
        $riwayat->assertSee('TOTAL PENJUALAN HARI INI');
        $riwayat->assertSee($penjualan->nomor_invoice);
        $riwayat->assertSee('Detail');
        $riwayat->assertSee('Cetak Struk');

        // Halaman detail transaksi milik kasir
        $this->actingAs($kasir)->get("/kasir/transaksi/{$penjualan->id}")
            ->assertStatus(200)
            ->assertSee($penjualan->nomor_invoice)
            ->assertSee('Kopi Susu Gula Aren')
            ->assertSee('Cetak Struk');

        // Halaman struk realistis lengkap mandiri (tanpa sidebar dasbor, hanya tombol kembali ke riwayat & cetak struk)
        $this->actingAs($kasir)->get("/kasir/transaksi/{$penjualan->id}/struk")
            ->assertStatus(200)
            ->assertSee('struk-termal')
            ->assertSee('struk-barcode')
            ->assertSee('Kembali ke Riwayat Transaksi')
            ->assertSee('Cetak Struk')
            ->assertDontSee('Transaksi Baru')
            ->assertSee('KAFEINA')
            ->assertDontSee('KAFEINA ATELIER')
            ->assertSee($penjualan->nomor_invoice)
            ->assertSee('TUNAI DITERIMA')
            ->assertSee('KEMBALIAN')
            ->assertDontSee('dasbor-sidebar');

        // Kasir lain tidak boleh melihat detail atau struk transaksi kasir ini
        $kasirLain = Pengguna::create([
            'nama' => 'Kasir Kedua',
            'email' => 'kasir.kedua@kedai.com',
            'kata_sandi' => 'password123',
            'peran' => 'kasir',
        ]);

        $this->actingAs($kasirLain)->get("/kasir/transaksi/{$penjualan->id}")->assertStatus(403);
        $this->actingAs($kasirLain)->get("/kasir/transaksi/{$penjualan->id}/struk")->assertStatus(403);
    }

    public function test_kasir_dapat_mengubah_profil_dan_kata_sandi_tetapi_tidak_dapat_mengubah_peran(): void
    {
        $kasir = Pengguna::where('peran', 'kasir')->first();

        $this->actingAs($kasir)->get('/kasir/profil')
            ->assertStatus(200)
            ->assertSee('Informasi Profil Kasir')
            ->assertSee('Keamanan &amp; Kata Sandi', false);

        // Nama dengan angka harus ditolak
        $this->actingAs($kasir)->put('/kasir/profil', [
            'nama' => 'Kasir 99',
            'email' => 'kasir.baru@kedai.com',
        ])->assertSessionHasErrors(['nama']);

        // Update nama & email valid, coba manipulasi peran ke admin -> peran harus tetap 'kasir'
        $this->actingAs($kasir)->put('/kasir/profil', [
            'nama' => 'Kasir Utama Atelier',
            'email' => 'kasir.utama@kedai.com',
            'peran' => 'admin',
        ])->assertRedirect();

        $kasir->refresh();
        $this->assertEquals('Kasir Utama Atelier', $kasir->nama);
        $this->assertEquals('kasir.utama@kedai.com', $kasir->email);
        $this->assertEquals('kasir', $kasir->peran);

        // Ganti sandi gagal jika kata sandi lama salah
        $this->actingAs($kasir)->put('/kasir/profil/sandi', [
            'kata_sandi_lama' => 'salahbanget',
            'kata_sandi_baru' => 'sandiBaru123',
            'kata_sandi_baru_confirmation' => 'sandiBaru123',
        ])->assertSessionHasErrors(['kata_sandi_lama']);

        // Ganti sandi berhasil jika kata sandi lama benar
        $this->actingAs($kasir)->put('/kasir/profil/sandi', [
            'kata_sandi_lama' => 'password123',
            'kata_sandi_baru' => 'sandiBaruAman',
            'kata_sandi_baru_confirmation' => 'sandiBaruAman',
        ])->assertRedirect()->assertSessionHas('pesan_sukses');

        $kasir->refresh();
        $this->assertTrue(Hash::check('sandiBaruAman', $kasir->kata_sandi));
    }
}
