<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bahan');
            $table->string('satuan', 50); // kg, gram, liter, ml, buah, porsi
            $table->decimal('stok', 10, 2)->default(0);
            $table->decimal('harga_per_satuan', 12, 2)->default(0);
            // Nilai gizi per satuan
            $table->decimal('kalori_per_satuan', 8, 2)->default(0);
            $table->decimal('protein_per_satuan', 8, 2)->default(0);
            $table->decimal('karbohidrat_per_satuan', 8, 2)->default(0);
            $table->decimal('lemak_per_satuan', 8, 2)->default(0);
            $table->decimal('serat_per_satuan', 8, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahans');
    }
};
