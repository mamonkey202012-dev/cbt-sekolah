<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PaketUjian extends Model
{
    protected $fillable = array('nama', 'mapel_id', 'jumlah_soal', 'acak_soal', 'acak_jawaban', 'durasi_menit');

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class);
    }

    // Relasi Many-to-Many ke Bank Soal melalui tabel pivot paket_soal_items
    public function bankSoal(): BelongsToMany
    {
        return $this->belongsToMany(BankSoal::class, 'paket_soal_items');
    }
}