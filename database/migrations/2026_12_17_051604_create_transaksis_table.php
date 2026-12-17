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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique(); // Contoh: TRX-261116-TQWF
            $table->foreignId('id_pelanggan')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_kasir')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('metode_pembayaran', ['Tunai', 'QRIS']);
            $table->dateTime('waktu_tanggal_transaksi');
            $table->date('tanggal_ambil');
            $table->text('catatan')->nullable();
            $table->decimal('qty_harga', 12, 2); // Total harga
            $table->decimal('nominal', 12, 2)->default(0); // Uang dibayarkan
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->enum('status_pembayaran', ['Belum Dibayar', 'Sudah Dibayar'])->default('Belum Dibayar');
            $table->enum('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
