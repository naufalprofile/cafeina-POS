<?php

namespace Tests\Feature;

use App\Models\DetailPenjualan;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_tables_and_relationships_work_properly(): void
    {
        $this->seed();
        // 1. Pengguna
        $pengguna = Pengguna::where('email', 'admin@kedai.com')->first();
        $this->assertNotNull($pengguna);
        $this->assertEquals('admin', $pengguna->peran);

        // 2. Kategori & Produk
        $kategori = Kategori::where('nama_kategori', 'Kopi')->first();
        $this->assertNotNull($kategori);
        $this->assertTrue($kategori->produk()->count() > 0);

        $produk = $kategori->produk()->first();
        $this->assertEquals($kategori->id, $produk->kategori->id);

        // 3. Penjualan & DetailPenjualan
        $persentasePajak = config('pos.pajak');
        $this->assertEquals(10, $persentasePajak);

        $subtotal = 36000;
        $diskon = 0;
        $totalPajak = ($subtotal - $diskon) * ($persentasePajak / 100);
        $totalBayar = ($subtotal - $diskon) + $totalPajak;

        $penjualan = Penjualan::create([
            'pengguna_id' => $pengguna->id,
            'nomor_invoice' => 'INV-TEST-001',
            'tanggal_penjualan' => now(),
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'persentase_pajak' => $persentasePajak,
            'total_pajak' => $totalPajak,
            'total_bayar' => $totalBayar,
            'uang_diterima' => 50000,
            'kembalian' => 50000 - $totalBayar,
        ]);

        $detail = DetailPenjualan::create([
            'penjualan_id' => $penjualan->id,
            'produk_id' => $produk->id,
            'jumlah' => 2,
            'harga' => 18000,
            'subtotal' => 36000,
        ]);

        $riwayat = RiwayatStok::create([
            'produk_id' => $produk->id,
            'pengguna_id' => $pengguna->id,
            'penjualan_id' => $penjualan->id,
            'jenis' => 'keluar',
            'jumlah' => 2,
            'stok_sebelum' => 50,
            'stok_sesudah' => 48,
            'keterangan' => 'Penjualan '.$penjualan->nomor_invoice,
        ]);

        // Assert relationships
        $this->assertEquals($penjualan->id, $detail->penjualan->id);
        $this->assertEquals($produk->id, $detail->produk->id);
        $this->assertEquals($pengguna->id, $penjualan->pengguna->id);
        $this->assertEquals(1, $penjualan->detailPenjualan()->count());
        $this->assertEquals($penjualan->id, $riwayat->penjualan->id);
        $this->assertEquals($pengguna->id, $riwayat->pengguna->id);
        $this->assertEquals($produk->id, $riwayat->produk->id);

        // Cleanup test transaction
        $riwayat->delete();
        $detail->delete();
        $penjualan->delete();
    }
}
