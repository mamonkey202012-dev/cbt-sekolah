<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_ujians', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->foreignId('mapel_id')->constrained('mapels')->cascadeOnDelete();
            $table->integer('jumlah_soal');
            $table->boolean('acak_soal')->default(true);
            $table->boolean('acak_jawaban')->default(true);
            $table->integer('durasi_menit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_ujians');
    }
};