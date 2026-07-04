<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsiJawaban extends Model
{
    // Tambahkan baris ini untuk membuka izin akses simpan data opsi
    protected $fillable = [
        'bank_soal_id', 
        'teks', 
        'is_benar'
    ];
}