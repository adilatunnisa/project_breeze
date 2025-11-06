<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id(); // id (auto increment)
            $table->string('kode_barang');
            $table->string('nama_barang');
            $table->string('kategori');
            $table->string('deskripsi')->nullable();
            $table->string('status')->default('tersedia');
            $table->string('lokasi_barang')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
