<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alat', 12)->unique();
            $table->string('gambar')->nullable();
            $table->string('nama_alat', 120);
            $table->string('jenis', 40);
            $table->string('kondisi', 40);
            $table->string('status', 40);
            $table->string('merk', 80);
            $table->unsignedInteger('harga_sewa')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};