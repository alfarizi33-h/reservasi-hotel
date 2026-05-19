<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kamar')->unique();
            $table->enum('tipe', ['Standard', 'Deluxe', 'Suite', 'Family']);
            $table->enum('bed', ['Single', 'Double']);
            $table->decimal('harga', 10, 2);
            $table->enum('status', ['kosong', 'terisi'])->default('kosong');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
