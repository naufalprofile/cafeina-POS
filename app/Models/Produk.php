<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'harga',
        'stok',
        'stok_minimum',
        'satuan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'produk_id');
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'produk_id');
    }

    /**
     * Kembalikan jalur relatif foto lokal di public/aset/gambar sesuai nama dan kategori produk.
     */
    public function pathGambar(): string
    {
        $petaGambar = [
            // Kategori Kopi
            'Kopi Susu Gula Aren' => 'aset/gambar/kopi/kopi-susu-gula-aren.jpg',
            'Americano Spesialitas' => 'aset/gambar/kopi/americano-spesialitas.jpg',
            'Smoked Vanilla Cortado' => 'aset/gambar/kopi/smoked-vanilla-cortado.jpg',
            'Cold Brew Reserve' => 'aset/gambar/kopi/cold-brew-reserve.jpg',
            'Espresso Single Origin' => 'aset/gambar/kopi/espresso-single-origin.jpg',
            'Caramel Macchiato' => 'aset/gambar/kopi/caramel-macchiato.jpg',
            'Cafe Latte Klasik' => 'aset/gambar/kopi/cafe-latte-klasik.jpg',
            'Cappuccino Tradisional' => 'aset/gambar/kopi/cappuccino-tradisional.jpg',
            'Manual Brew V60' => 'aset/gambar/kopi/manual-brew-v60.jpg',
            'Affogato Vanilla' => 'aset/gambar/kopi/affogato-vanilla.jpg',

            // Kategori Non-Kopi
            'Ceremonial Matcha Latte' => 'aset/gambar/non-kopi/ceremonial-matcha-latte.jpg',
            'Artisan Hot Cacao Elixir' => 'aset/gambar/non-kopi/artisan-hot-cacao-elixir.jpg',
            'Sparkling Lemon Herbs Tea' => 'aset/gambar/non-kopi/sparkling-lemon-herbs-tea.jpg',
            'Earl Grey Milk Tea' => 'aset/gambar/non-kopi/earl-grey-milk-tea.jpg',
            'Strawberry Hibiscus Tea' => 'aset/gambar/non-kopi/strawberry-hibiscus-tea.jpg',
            'Hojicha Roasted Latte' => 'aset/gambar/non-kopi/hojicha-roasted-latte.jpg',
            'Taro Velvet Cream' => 'aset/gambar/non-kopi/taro-velvet-cream.jpg',
            'Red Velvet Frappe' => 'aset/gambar/non-kopi/red-velvet-frappe.jpg',
            'Chamomile Honey Tea' => 'aset/gambar/non-kopi/chamomile-honey-tea.jpg',
            'Fresh Lychee Sparkler' => 'aset/gambar/non-kopi/fresh-lychee-sparkler.jpg',

            // Kategori Makanan
            'Croissant Butter Cokelat' => 'aset/gambar/makanan/croissant-butter-cokelat.jpg',
            'Wagyu Truffle Toastie' => 'aset/gambar/makanan/wagyu-truffle-toastie.jpg',
            'Crispy Truffle Fries' => 'aset/gambar/makanan/crispy-truffle-fries.jpg',
            'Roti Bakar Coklat Keju' => 'aset/gambar/makanan/roti-bakar-coklat-keju.jpg',
            'Pain Au Chocolat' => 'aset/gambar/makanan/pain-au-chocolat.jpg',
            'Beef Puff Pastry' => 'aset/gambar/makanan/beef-puff-pastry.jpg',
            'Choco Lava Cake' => 'aset/gambar/makanan/choco-lava-cake.jpg',
            'Almond Croissant' => 'aset/gambar/makanan/almond-croissant.jpg',
            'Cheesy Garlic Toast' => 'aset/gambar/makanan/cheesy-garlic-toast.jpg',
            'Cireng Crispy Bumbu Rujak' => 'aset/gambar/makanan/cireng-crispy-bumbu-rujak.jpg',
        ];

        if (isset($petaGambar[$this->nama_produk])) {
            return $petaGambar[$this->nama_produk];
        }

        $namaKategori = strtolower($this->kategori->nama_kategori ?? '');

        return match ($namaKategori) {
            'kopi' => 'aset/gambar/pilar-kopi.jpg',
            'non-kopi' => 'aset/gambar/pilar-non-kopi.jpg',
            'makanan' => 'aset/gambar/pilar-makanan.jpg',
            default => 'aset/gambar/hero-kopi.jpg',
        };
    }
}
