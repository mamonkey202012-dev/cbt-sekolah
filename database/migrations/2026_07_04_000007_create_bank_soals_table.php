<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mapel_id')->constrained('mapels')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete(); // ID Guru pembuat soal dari tabel users
            $table->longText('pertanyaan'); // LongText mendukung html/media kaya dari WYSIWYG editor
            $table->enum('tipe', array('pilihan_ganda', 'esai'))->default('pilihan_ganda');
            $table->string('gambar')->nullable();
            $table->string('audio')->nullable();
            $table->string('video')->nullable();
            $table->enum('tingkat_kesulitan', array('mudah', 'sedang', 'sulit'))->default('sedang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_soals');
    }
};