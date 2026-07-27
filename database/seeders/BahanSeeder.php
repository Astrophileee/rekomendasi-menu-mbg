<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = 'C:/project_Python/App_MBG/etl/output/dataset_cleaned.csv';
        
        if (!file_exists($csvPath)) {
            $this->command->error("File dataset tidak ditemukan di: {$csvPath}");
            return;
        }

        $file = fopen($csvPath, 'r');
        
        // Baca header
        $header = fgetcsv($file);
        
        // Mapping index kolom (id_bahan,nama_bahan,kategori,bdd_persen,harga_per_100g_rp,energi_kkal,protein_g,lemak_g,karbohidrat_g)
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Bahan::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        while (($row = fgetcsv($file)) !== false) {
            // Asumsi susunan kolom sama dengan header:
            // 0: id_bahan, 1: nama_bahan, 2: kategori, 3: bdd_persen, 4: harga_per_100g_rp
            // 5: energi_kkal, 6: protein_g, 7: lemak_g, 8: karbohidrat_g
            
            $kategori = $row[2];
            
            // Skip bahan pelengkap
            if (in_array($kategori, ['Lemak & Minyak', 'Pemanis'])) {
                continue;
            }
            
            Bahan::create([
                'id'                     => (int)$row[0],
                'nama_bahan'             => $row[1],
                'kategori'               => $row[2], // simpan kategori di kolom resminya
                'satuan'                 => '100g', // default satuan untuk LP model
                'stok'                   => 1000,   // dummy stok awal
                'harga_per_satuan'       => (float)$row[4],
                'kalori_per_satuan'      => (float)$row[5],
                'protein_per_satuan'     => (float)$row[6],
                'lemak_per_satuan'       => (float)$row[7],
                'karbohidrat_per_satuan' => (float)$row[8],
                'serat_per_satuan'       => 0, // tidak ada di dataset
                'keterangan'             => null, // kosongkan keterangan
            ]);
        }
        
        fclose($file);
        $this->command->info("Data bahan berhasil diseed dari CSV Python ETL!");
    }
}
