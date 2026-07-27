<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekomendasiMenu extends Model
{
    use HasFactory;

    protected $table = 'rekomendasi_menus';

    protected $fillable = [
        'ahli_gizi_id',
        'nama_rekomendasi',
        'tanggal_rekomendasi',
        'kategori_waktu',
        'kategori_porsi',
        'target_porsi',
        'target_kalori',
        'target_protein',
        'target_karbohidrat',
        'target_lemak',
        'target_biaya',
        'total_kalori_hasil',
        'total_protein_hasil',
        'total_karbohidrat_hasil',
        'total_lemak_hasil',
        'total_biaya_hasil',
        'catatan',
        'status',
        'catatan_cdp',
        'catatan_sppg',
    ];

    protected $casts = [
        'tanggal_rekomendasi'    => 'date',
        'target_kalori'          => 'decimal:2',
        'target_protein'         => 'decimal:2',
        'target_karbohidrat'     => 'decimal:2',
        'target_lemak'           => 'decimal:2',
        'target_biaya'           => 'decimal:2',
        'total_kalori_hasil'     => 'decimal:2',
        'total_protein_hasil'    => 'decimal:2',
        'total_karbohidrat_hasil'=> 'decimal:2',
        'total_lemak_hasil'      => 'decimal:2',
        'total_biaya_hasil'      => 'decimal:2',
    ];

    /**
     * Relasi ke Ahli Gizi (User) yang membuat rekomendasi.
     */
    public function ahliGizi()
    {
        return $this->belongsTo(User::class, 'ahli_gizi_id');
    }

    /**
     * Relasi ke detail kombinasi bahan.
     */
    public function details()
    {
        return $this->hasMany(RekomendasiMenuDetail::class);
    }

    /**
     * Hitung ulang total gizi dan biaya dari seluruh detail bahan, lalu simpan.
     */
    public function hitungTotalGizi(): void
    {
        $totals = [
            'total_kalori_hasil'      => 0,
            'total_protein_hasil'     => 0,
            'total_karbohidrat_hasil' => 0,
            'total_lemak_hasil'       => 0,
            'total_biaya_hasil'       => 0,
        ];

        foreach ($this->details()->with('bahan')->get() as $detail) {
            $totals['total_kalori_hasil']      += $detail->bahan->kalori_per_satuan * $detail->jumlah;
            $totals['total_protein_hasil']     += $detail->bahan->protein_per_satuan * $detail->jumlah;
            $totals['total_karbohidrat_hasil'] += $detail->bahan->karbohidrat_per_satuan * $detail->jumlah;
            $totals['total_lemak_hasil']       += $detail->bahan->lemak_per_satuan * $detail->jumlah;
            $totals['total_biaya_hasil']       += $detail->bahan->harga_per_satuan * $detail->jumlah;
        }

        $this->update($totals);
    }

    /**
     * Label status yang ramah dibaca.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending'         => 'Menunggu Verifikasi',
            'disetujui_cdp'   => 'Disetujui CDP',
            'ditolak_cdp'     => 'Ditolak CDP',
            'disetujui_akhir' => 'Disetujui Final',
            'ditolak_sppg'    => 'Ditolak Kepala SPPG',
            default           => ucfirst($this->status),
        };
    }

    /**
     * Warna badge Tailwind berdasarkan status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending'         => 'bg-yellow-100 text-yellow-800 ring-yellow-200',
            'disetujui_cdp'   => 'bg-blue-100 text-blue-800 ring-blue-200',
            'ditolak_cdp'     => 'bg-red-100 text-red-800 ring-red-200',
            'disetujui_akhir' => 'bg-green-100 text-green-800 ring-green-200',
            'ditolak_sppg'    => 'bg-rose-100 text-rose-800 ring-rose-200',
            default           => 'bg-gray-100 text-gray-800 ring-gray-200',
        };
    }
}
