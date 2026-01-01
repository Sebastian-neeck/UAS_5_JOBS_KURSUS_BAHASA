<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKursus extends Model
{
    use HasFactory;

    protected $table = 'jenis_kursus';
    protected $fillable = ['nama', 'deskripsi', 'level', 'harga', 'durasi_jam'];

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }
}