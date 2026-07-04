<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('jadwal_ujian_id')->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->decimal('nilai_pg', 5, 2)->default(0.00); // Format desimal aman untuk pembagian score ujian (skala 0.00 - 100.00)
            $table->decimal('nilai_esai', 5, 2)->default(0.00);
            $table->decimal('nilai_akhir', 5, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};