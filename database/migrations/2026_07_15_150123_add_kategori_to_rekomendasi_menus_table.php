<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rekomendasi_menus', function (Blueprint $table) {
            $table->string('kategori_waktu')->nullable()->after('tanggal_rekomendasi'); // Makan Pagi, Makan Siang
            $table->string('kategori_porsi')->nullable()->after('kategori_waktu'); // Porsi Besar, Porsi Kecil
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekomendasi_menus', function (Blueprint $table) {
            $table->dropColumn(['kategori_waktu', 'kategori_porsi']);
        });
    }
};
