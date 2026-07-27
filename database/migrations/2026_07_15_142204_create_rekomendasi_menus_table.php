<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasi_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ahli_gizi_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_rekomendasi');
            $table->date('tanggal_rekomendasi');

            // Target AKG & Biaya
            $table->decimal('target_kalori', 8, 2)->default(0);
            $table->decimal('target_protein', 8, 2)->default(0);
            $table->decimal('target_karbohidrat', 8, 2)->default(0);
            $table->decimal('target_lemak', 8, 2)->default(0);
            $table->decimal('target_biaya', 12, 2)->default(0);

            // Hasil aktual dari kombinasi bahan yang dipilih
            $table->decimal('total_kalori_hasil', 8, 2)->default(0);
            $table->decimal('total_protein_hasil', 8, 2)->default(0);
            $table->decimal('total_karbohidrat_hasil', 8, 2)->default(0);
            $table->decimal('total_lemak_hasil', 8, 2)->default(0);
            $table->decimal('total_biaya_hasil', 12, 2)->default(0);

            $table->text('catatan')->nullable();

            // Workflow status: pending → disetujui_cdp / ditolak_cdp → disetujui_akhir / ditolak_sppg
            $table->enum('status', [
                'pending',
                'disetujui_cdp',
                'ditolak_cdp',
                'disetujui_akhir',
                'ditolak_sppg',
            ])->default('pending');

            $table->text('catatan_cdp')->nullable();
            $table->text('catatan_sppg')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_menus');
    }
};
