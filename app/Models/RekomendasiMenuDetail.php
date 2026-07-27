<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekomendasiMenuDetail extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_menu_details';

    protected $fillable = [
        'rekomendasi_menu_id',
        'bahan_id',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    /**
     * Relasi ke rekomendasi induk.
     */
    public function rekomendasiMenu()
    {
        return $this->belongsTo(RekomendasiMenu::class);
    }

    /**
     * Relasi ke bahan.
     */
    public function bahan()
    {
        return $this->belongsTo(Bahan::class);
    }

    /**
     * Kalkulasi nilai gizi detail ini berdasarkan jumlah.
     */
    public function kaloriTotal(): float
    {
        return $this->bahan->kalori_per_satuan * $this->jumlah;
    }

    public function proteinTotal(): float
    {
        return $this->bahan->protein_per_satuan * $this->jumlah;
    }

    public function karbohidratTotal(): float
    {
        return $this->bahan->karbohidrat_per_satuan * $this->jumlah;
    }

    public function lemakTotal(): float
    {
        return $this->bahan->lemak_per_satuan * $this->jumlah;
    }

    public function biayaTotal(): float
    {
        return $this->bahan->harga_per_satuan * $this->jumlah;
    }
}
