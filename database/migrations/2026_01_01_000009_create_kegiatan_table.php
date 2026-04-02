<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panti_asuhan_id')->constrained('panti_asuhan')->onDelete('cascade');
            $table->string('nama_kegiatan', '100');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('lokasi', '100')->nullable();
            $table->enum('status', ['direncanakan', 'berlangsung', 'selesai', 'dibatalkan'])->default('direncanakan');
            $table->integer('jumlah_peserta')->nullable();
            $table->string('penanggung_jawab', '100')->nullable();
            $table->string('dokumentasi', '255')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
         
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
