<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel peminjaman.
     */
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_peminjam'); // siswa / guru / lainnya
            $table->string('peminjam_id'); // ID dari peminjam
            $table->string('barang_id'); // Nama / ID barang
            $table->dateTime('tanggal_pinjam'); // Waktu pinjam
            $table->dateTime('tanggal_kembali')->nullable(); // Waktu kembali
            $table->text('keterangan')->nullable(); // Catatan tambahan
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Hapus tabel saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
