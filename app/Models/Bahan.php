<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bahan',
        'kategori',
        'satuan',
        'stok',
        'harga_per_satuan',
        'kalori_per_satuan',
        'protein_per_satuan',
        'karbohidrat_per_satuan',
        'lemak_per_satuan',
        'serat_per_satuan',
        'keterangan',
    ];

    protected $casts = [
        'stok'                   => 'decimal:2',
        'harga_per_satuan'       => 'decimal:2',
        'kalori_per_satuan'      => 'decimal:2',
        'protein_per_satuan'     => 'decimal:2',
        'karbohidrat_per_satuan' => 'decimal:2',
        'lemak_per_satuan'       => 'decimal:2',
        'serat_per_satuan'       => 'decimal:2',
    ];

    /**
     * Relasi ke detail rekomendasi yang menggunakan bahan ini.
     */
    public function rekomendasiDetails()
    {
        return $this->hasMany(RekomendasiMenuDetail::class);
    }

    /**
     * Hitung total nilai gizi berdasarkan jumlah bahan yang digunakan.
     */
    public function nilaiGiziTotal(float $jumlah): array
    {
        return [
            'kalori'      => $this->kalori_per_satuan * $jumlah,
            'protein'     => $this->protein_per_satuan * $jumlah,
            'karbohidrat' => $this->karbohidrat_per_satuan * $jumlah,
            'lemak'       => $this->lemak_per_satuan * $jumlah,
            'biaya'       => $this->harga_per_satuan * $jumlah,
        ];
    }
}
