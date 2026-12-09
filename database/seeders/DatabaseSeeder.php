<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\RiwayatStok;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna (Admin & Kasir)
        $admin = Pengguna::firstOrCreate(
            ['email' => 'admin@kedai.com'],
            [
                'nama' => 'Admin Kedai',
                'kata_sandi' => Hash::make('password123'),
                'peran' => 'admin',
            ]
        );

        $kasir = Pengguna::firstOrCreate(
            ['email' => 'kasir@kedai.com'],
            [
                'nama' => 'Kasir Kedai',
                'kata_sandi' => Hash::make('password123'),
                'peran' => 'kasir',
            ]
        );

        // 2. Kategori Kedai Kopi & Makanan
        $katKopi = Kategori::firstOrCreate(
            ['nama_kategori' => 'Kopi'],
            ['deskripsi' => 'Aneka racikan kopi espresso-based dan manual brew Nusantara']
        );

        $katNonKopi = Kategori::firstOrCreate(
            ['nama_kategori' => 'Non-Kopi'],
            ['deskripsi' => 'Aneka minuman segar, teh artisanal, cokelat, dan susu']
        );

        $katMakanan = Kategori::firstOrCreate(
            ['nama_kategori' => 'Makanan'],
            ['deskripsi' => 'Kudapan patisserie dan hidangan gurih pendamping kopi']
        );

        // 3. Produk Menu Kedai (10 Kopi, 10 Non-Kopi, 10 Makanan)
        $daftarProduk = [
            // Kategori Kopi (10 Item)
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Kopi Susu Gula Aren',
                'harga' => 18000,
                'stok' => 50,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Americano Spesialitas',
                'harga' => 15000,
                'stok' => 40,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Smoked Vanilla Cortado',
                'harga' => 22000,
                'stok' => 30,
                'stok_minimum' => 8,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Cold Brew Reserve',
                'harga' => 20000,
                'stok' => 25,
                'stok_minimum' => 5,
                'satuan' => 'botol',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Espresso Single Origin',
                'harga' => 14000,
                'stok' => 45,
                'stok_minimum' => 10,
                'satuan' => 'cangkir',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Caramel Macchiato',
                'harga' => 22000,
                'stok' => 35,
                'stok_minimum' => 8,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Cafe Latte Klasik',
                'harga' => 19000,
                'stok' => 40,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Cappuccino Tradisional',
                'harga' => 19000,
                'stok' => 40,
                'stok_minimum' => 10,
                'satuan' => 'cangkir',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Manual Brew V60',
                'harga' => 22000,
                'stok' => 30,
                'stok_minimum' => 5,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katKopi->id,
                'nama_produk' => 'Affogato Vanilla',
                'harga' => 20000,
                'stok' => 25,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],

            // Kategori Non-Kopi (10 Item)
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Ceremonial Matcha Latte',
                'harga' => 20000,
                'stok' => 35,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Artisan Hot Cacao Elixir',
                'harga' => 22000,
                'stok' => 30,
                'stok_minimum' => 5,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Sparkling Lemon Herbs Tea',
                'harga' => 14000,
                'stok' => 45,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Earl Grey Milk Tea',
                'harga' => 18000,
                'stok' => 40,
                'stok_minimum' => 8,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Strawberry Hibiscus Tea',
                'harga' => 16000,
                'stok' => 35,
                'stok_minimum' => 8,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Hojicha Roasted Latte',
                'harga' => 21000,
                'stok' => 30,
                'stok_minimum' => 6,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Taro Velvet Cream',
                'harga' => 18000,
                'stok' => 35,
                'stok_minimum' => 8,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Red Velvet Frappe',
                'harga' => 21000,
                'stok' => 30,
                'stok_minimum' => 6,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Chamomile Honey Tea',
                'harga' => 15000,
                'stok' => 40,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katNonKopi->id,
                'nama_produk' => 'Fresh Lychee Sparkler',
                'harga' => 17000,
                'stok' => 40,
                'stok_minimum' => 10,
                'satuan' => 'gelas',
                'status' => 'aktif',
            ],

            // Kategori Makanan (10 Item)
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Croissant Butter Cokelat',
                'harga' => 18000,
                'stok' => 25,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Wagyu Truffle Toastie',
                'harga' => 28000,
                'stok' => 20,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Crispy Truffle Fries',
                'harga' => 16000,
                'stok' => 35,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Roti Bakar Coklat Keju',
                'harga' => 15000,
                'stok' => 30,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Pain Au Chocolat',
                'harga' => 19000,
                'stok' => 25,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Beef Puff Pastry',
                'harga' => 22000,
                'stok' => 20,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Choco Lava Cake',
                'harga' => 22000,
                'stok' => 20,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Almond Croissant',
                'harga' => 20000,
                'stok' => 25,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Cheesy Garlic Toast',
                'harga' => 17000,
                'stok' => 30,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
            [
                'kategori_id' => $katMakanan->id,
                'nama_produk' => 'Cireng Crispy Bumbu Rujak',
                'harga' => 14000,
                'stok' => 35,
                'stok_minimum' => 5,
                'satuan' => 'porsi',
                'status' => 'aktif',
            ],
        ];

        foreach ($daftarProduk as $item) {
            $produk = Produk::firstOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );

            // Catat stok awal ke riwayat_stok jika belum ada
            RiwayatStok::firstOrCreate(
                [
                    'produk_id' => $produk->id,
                    'keterangan' => 'Stok awal sistem',
                ],
                [
                    'pengguna_id' => $admin->id,
                    'penjualan_id' => null,
                    'jenis' => 'masuk',
                    'jumlah' => $item['stok'],
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $item['stok'],
                ]
            );
        }
    }
}
