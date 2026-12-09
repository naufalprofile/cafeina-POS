<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'pengguna_id',
        'nomor_invoice',
        'tanggal_penjualan',
        'subtotal',
        'diskon',
        'persentase_pajak',
        'total_pajak',
        'total_bayar',
        'uang_diterima',
        'kembalian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penjualan' => 'datetime',
            'subtotal' => 'decimal:2',
            'diskon' => 'decimal:2',
            'persentase_pajak' => 'decimal:2',
            'total_pajak' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'uang_diterima' => 'decimal:2',
            'kembalian' => 'decimal:2',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function detailPenjualan(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }

    public function riwayatStok(): HasMany
    {
        return $this->hasMany(RiwayatStok::class, 'penjualan_id');
    }
}
