<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->string('kode_kamar');
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('lama_malam');
            $table->decimal('total', 10, 2);
            $table->string('metode_pembayaran')->default('cash');
            $table->enum('status_reservasi', ['pending', 'booking_berhasil', 'ditolak', 'selesai'])->default('pending');
            $table->enum('status_bayar', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
