<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katalog_barang', function (Blueprint $table) {
            $table->string('kode_barang', 30)->primary();
            $table->string('nama_barang', 150);
            $table->string('kategori', 100);
            $table->text('spesifikasi')->nullable();
            $table->string('satuan_unit', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog_barang');
    }
};
