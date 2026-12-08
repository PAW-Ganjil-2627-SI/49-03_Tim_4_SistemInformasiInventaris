<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rak', function (Blueprint $table) {
            $table->string('kode', 10)->primary();
            $table->string('lorong', 50);
            $table->unsignedInteger('kapasitas');
            $table->unsignedInteger('terisi')->default(0);
            $table->string('tipe', 50);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rak');
    }
};
