<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_kendaraan', 50);
            $table->string('nama_kendaraan', 150);
            $table->string('nomor_seri', 100)->unique();
            $table->string('kondisi', 50);
            $table->date('perawatan_terakhir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
