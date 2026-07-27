<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bahans = Bahan::orderByDesc('id')->get();
        return view('pengelola-bahan.bahans.index', compact('bahans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan'             => 'required|string|max:255',
            'kategori'               => 'required|string|max:50',
            'satuan'                 => 'required|string|max:50',
            'stok'                   => 'required|numeric|min:0',
            'harga_per_satuan'       => 'required|numeric|min:0',
            'kalori_per_satuan'      => 'required|numeric|min:0',
            'protein_per_satuan'     => 'required|numeric|min:0',
            'karbohidrat_per_satuan' => 'required|numeric|min:0',
            'lemak_per_satuan'       => 'required|numeric|min:0',
            'serat_per_satuan'       => 'required|numeric|min:0',
            'keterangan'             => 'nullable|string',
        ]);

        Bahan::create($request->only([
            'nama_bahan', 'kategori', 'satuan', 'stok', 'harga_per_satuan',
            'kalori_per_satuan', 'protein_per_satuan', 'karbohidrat_per_satuan',
            'lemak_per_satuan', 'serat_per_satuan', 'keterangan',
        ]));

        return redirect()->route('pengelola-bahan.bahans.index')
            ->with('success', 'Bahan berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bahan $bahan)
    {
        $request->validate([
            'nama_bahan'             => 'required|string|max:255',
            'kategori'               => 'required|string|max:50',
            'satuan'                 => 'required|string|max:50',
            'stok'                   => 'required|numeric|min:0',
            'harga_per_satuan'       => 'required|numeric|min:0',
            'kalori_per_satuan'      => 'required|numeric|min:0',
            'protein_per_satuan'     => 'required|numeric|min:0',
            'karbohidrat_per_satuan' => 'required|numeric|min:0',
            'lemak_per_satuan'       => 'required|numeric|min:0',
            'serat_per_satuan'       => 'required|numeric|min:0',
            'keterangan'             => 'nullable|string',
        ]);

        $bahan->update($request->only([
            'nama_bahan', 'kategori', 'satuan', 'stok', 'harga_per_satuan',
            'kalori_per_satuan', 'protein_per_satuan', 'karbohidrat_per_satuan',
            'lemak_per_satuan', 'serat_per_satuan', 'keterangan',
        ]));

        return redirect()->route('pengelola-bahan.bahans.index')
            ->with('success', 'Bahan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bahan $bahan)
    {
        $bahan->delete();

        return redirect()->route('pengelola-bahan.bahans.index')
            ->with('success', 'Bahan berhasil dihapus.');
    }
}
