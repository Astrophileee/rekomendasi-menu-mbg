<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\RekomendasiMenu;
use App\Models\RekomendasiMenuDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class RekomendasiMenuController extends Controller
{
    // =============================================
    // AHLI GIZI — Kelola Rekomendasi
    // =============================================

    /**
     * Daftar riwayat rekomendasi milik ahli gizi yang login.
     */
    public function index()
    {
        $rekomendasis = RekomendasiMenu::where('ahli_gizi_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('ahli-gizi.rekomendasi.index', compact('rekomendasis'));
    }

    /**
     * Form buat rekomendasi baru.
     */
    public function create()
    {
        $bahans = Bahan::orderBy('nama_bahan')->get();
        return view('ahli-gizi.rekomendasi.create', compact('bahans'));
    }

    /**
     * Simpan rekomendasi baru beserta detail bahan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_rekomendasi'    => 'required|string|max:255',
            'tanggal_rekomendasi' => 'required|date',
            'kategori_waktu'      => 'required|string|max:100',
            'kategori_porsi'      => 'required|string|max:100',
            'target_porsi'        => 'required|integer|min:1',
            'target_kalori'       => 'required|numeric|min:0',
            'target_protein'      => 'required|numeric|min:0',
            'target_karbohidrat'  => 'required|numeric|min:0',
            'target_lemak'        => 'required|numeric|min:0',
            'target_biaya'        => 'required|numeric|min:0',
            'catatan'             => 'nullable|string',
        ]);

        try {
            // 1. Ambil bahan yang tersedia (stok > 0)
            $bahanTersedia = Bahan::where('stok', '>', 0)->get()->map(function($b) {
                return [
                    'id_bahan'           => $b->id,
                    'nama_bahan'         => $b->nama_bahan,
                    'kategori'           => $b->kategori ?? '', // Membaca dari kolom baru
                    'stok'               => (float) $b->stok, // Tambahkan stok
                    'harga_per_100g_rp'  => (float) $b->harga_per_satuan,
                    'energi_kkal'        => (float) $b->kalori_per_satuan,
                    'protein_g'          => (float) $b->protein_per_satuan,
                    'karbohidrat_g'      => (float) $b->karbohidrat_per_satuan,
                    'lemak_g'            => (float) $b->lemak_per_satuan,
                ];
            })->toArray();

            if (empty($bahanTersedia)) {
                return redirect()->back()->with('error', 'Tidak ada bahan baku yang tersedia (stok kosong).')->withInput();
            }

            // Panggil API Python
            $response = Http::timeout(60)->post('http://127.0.0.1:8000/api/recommend', [
                'target_porsi'       => (int) $request->target_porsi,
                'target_kalori'      => (float) $request->target_kalori,
                'target_protein'     => (float) $request->target_protein,
                'target_karbohidrat' => (float) $request->target_karbohidrat,
                'target_lemak'       => (float) $request->target_lemak,
                'target_biaya'       => (float) $request->target_biaya,
                'bahan_tersedia'     => $bahanTersedia,
            ]);

            if (!$response->successful()) {
                $errorMessage = 'Gagal memanggil API Python.';
                if ($response->status() == 400 && isset($response->json()['detail'])) {
                    $errorMessage = 'Simulasi gagal: ' . $response->json()['detail'];
                }
                return redirect()->back()->with('error', $errorMessage)->withInput();
            }

            $data = $response->json();
            $bahanTerpilih = $data['bahan_terpilih'] ?? [];

            if (empty($bahanTerpilih)) {
                return redirect()->back()->with('error', 'API tidak mengembalikan rekomendasi bahan yang valid.')->withInput();
            }

            $rekomendasiId = DB::transaction(function () use ($request, $bahanTerpilih) {
                $rekomendasi = RekomendasiMenu::create([
                    'ahli_gizi_id'        => Auth::id(),
                    'nama_rekomendasi'    => $request->nama_rekomendasi,
                    'tanggal_rekomendasi' => $request->tanggal_rekomendasi,
                    'kategori_waktu'      => $request->kategori_waktu,
                    'kategori_porsi'      => $request->kategori_porsi,
                    'target_porsi'        => $request->target_porsi,
                    'target_kalori'       => $request->target_kalori,
                    'target_protein'      => $request->target_protein,
                    'target_karbohidrat'  => $request->target_karbohidrat,
                    'target_lemak'        => $request->target_lemak,
                    'target_biaya'        => $request->target_biaya,
                    'catatan'             => $request->catatan,
                    'status'              => 'pending',
                ]);

                foreach ($bahanTerpilih as $item) {
                    // Karena python menggunakan porsi 100g, sedangkan di DB satuan = 100g. 
                    // Jumlah satuan = jumlah_gram / 100 (atau sama dengan jumlah porsi di python)
                    $jumlahSatuan = $item['jumlah_gram'] / 100;
                    
                    RekomendasiMenuDetail::create([
                        'rekomendasi_menu_id' => $rekomendasi->id,
                        'bahan_id'            => $item['id_bahan'],
                        'jumlah'              => $jumlahSatuan,
                    ]);
                }

                $rekomendasi->hitungTotalGizi();
                
                return $rekomendasi->id;
            });

            return redirect()->route('ahli-gizi.rekomendasi.show', $rekomendasiId)
                ->with('success', 'Rekomendasi menu berhasil dibuat melalui algoritma Linear Programming.');
                
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memanggil API: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Detail rekomendasi (shared view — diakses oleh semua role yang diizinkan).
     */
    public function show(RekomendasiMenu $rekomendasi)
    {
        $rekomendasi->load('details.bahan', 'ahliGizi');
        return view('rekomendasi.show', compact('rekomendasi'));
    }

    // =============================================
    // CDP — Verifikasi Awal
    // =============================================

    public function indexCdp()
    {
        $rekomendasis = RekomendasiMenu::where('status', 'pending')
            ->with('ahliGizi')
            ->orderByDesc('id')
            ->get();

        return view('cdp.rekomendasi.index', compact('rekomendasis'));
    }

    public function riwayatCdp()
    {
        $rekomendasis = RekomendasiMenu::whereIn('status', ['disetujui_cdp', 'ditolak_cdp', 'disetujui_akhir', 'ditolak_sppg'])
            ->with('ahliGizi')
            ->orderByDesc('updated_at')
            ->get();

        return view('cdp.riwayat.index', compact('rekomendasis'));
    }

    public function verifikasiCdp(Request $request, RekomendasiMenu $rekomendasi)
    {
        $request->validate([
            'aksi'        => 'required|in:setuju,tolak',
            'catatan_cdp' => 'nullable|string|max:1000',
        ]);

        if ($rekomendasi->status !== 'pending') {
            return redirect()->route('cdp.rekomendasi.index')
                ->with('error', 'Rekomendasi ini sudah diproses sebelumnya.');
        }

        $rekomendasi->update([
            'status'      => $request->aksi === 'setuju' ? 'disetujui_cdp' : 'ditolak_cdp',
            'catatan_cdp' => $request->catatan_cdp,
        ]);

        $pesan = $request->aksi === 'setuju'
            ? 'Rekomendasi berhasil disetujui.'
            : 'Rekomendasi berhasil ditolak.';

        return redirect()->route('cdp.rekomendasi.index')->with('success', $pesan);
    }

    // =============================================
    // KEPALA SPPG — Verifikasi Lanjutan
    // =============================================

    public function indexSppg()
    {
        $rekomendasis = RekomendasiMenu::where('status', 'disetujui_cdp')
            ->with('ahliGizi')
            ->orderByDesc('id')
            ->get();

        return view('kepala-sppg.rekomendasi.index', compact('rekomendasis'));
    }

    public function verifikasiSppg(Request $request, RekomendasiMenu $rekomendasi)
    {
        $request->validate([
            'aksi'         => 'required|in:setuju,tolak',
            'catatan_sppg' => 'nullable|string|max:1000',
        ]);

        if ($rekomendasi->status !== 'disetujui_cdp') {
            return redirect()->route('kepala-sppg.rekomendasi.index')
                ->with('error', 'Rekomendasi ini tidak dalam status yang dapat diverifikasi.');
        }

        DB::transaction(function () use ($request, $rekomendasi) {
            $rekomendasi->update([
                'status'       => $request->aksi === 'setuju' ? 'disetujui_akhir' : 'ditolak_sppg',
                'catatan_sppg' => $request->catatan_sppg,
            ]);

            // Jika disetujui, potong stok bahan
            if ($request->aksi === 'setuju') {
                $targetPorsi = $rekomendasi->target_porsi;
                foreach ($rekomendasi->details as $detail) {
                    $bahan = Bahan::find($detail->bahan_id);
                    if ($bahan) {
                        // total kebutuhan = jumlah satuan * target porsi
                        $totalKebutuhan = $detail->jumlah * $targetPorsi;
                        $bahan->decrement('stok', $totalKebutuhan);
                    }
                }
            }
        });

        $pesan = $request->aksi === 'setuju'
            ? 'Rekomendasi berhasil disetujui secara final dan stok bahan telah dipotong otomatis.'
            : 'Rekomendasi berhasil ditolak.';

        return redirect()->route('kepala-sppg.rekomendasi.index')->with('success', $pesan);
    }
}
