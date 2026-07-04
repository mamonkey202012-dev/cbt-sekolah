<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesi_ujian_id')->constrained('sesi_ujians')->cascadeOnDelete();
            $table->foreignId('bank_soal_id')->constrained('bank_soals')->cascadeOnDelete();
            // Nullable karena siswa mungkin mengosongkan jawaban atau ini berupa soal tipe Esai
            $table->foreignId('opsi_jawaban_id')->nullable()->constrained('opsi_jawabans')->cascadeOnDelete();
            $table->text('esai_jawaban')->nullable(); // Untuk menyimpan jawaban esai text murni
            $table->boolean('ragu_ragu')->default(false);
            $table->dateTime('waktu_jawab')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_siswas');
    }
};