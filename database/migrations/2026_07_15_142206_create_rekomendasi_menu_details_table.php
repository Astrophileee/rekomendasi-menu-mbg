<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasi_menu_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekomendasi_menu_id')->constrained('rekomendasi_menus')->cascadeOnDelete();
            $table->foreignId('bahan_id')->constrained('bahans')->cascadeOnDelete();
            $table->decimal('jumlah', 10, 2); // jumlah bahan yang digunakan (dalam satuan bahan)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_menu_details');
    }
};
