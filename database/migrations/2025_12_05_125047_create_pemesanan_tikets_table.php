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
        Schema::create('pemesanan_tikets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penumpang');
            $table->text('alamat_penumpang');
            $table->string('kota_tujuan');
            $table->integer('jumlah_beli');
            $table->bigInteger('harga_tiket'); // Harga per tiket
            $table->bigInteger('total_harga'); // Harga * Jumlah (sebelum diskon)
            $table->bigInteger('diskon');
            $table->bigInteger('total_bayar'); // Total Harga - Diskon
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan_tikets');
    }
};