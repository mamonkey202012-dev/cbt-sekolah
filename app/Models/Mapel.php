<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    // Daftarkan 'nama' dan 'kode' agar bisa disimpan secara massal
    protected $fillable = ['nama', 'kode'];
}