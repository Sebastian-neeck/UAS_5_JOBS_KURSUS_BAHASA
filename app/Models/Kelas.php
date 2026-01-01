<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_kursus_id',
        'teacher_id',
        'nama_kelas',
        'kode_kelas',
        'tanggal_mulai',
        'tanggal_selesai',
        'jadwal',           // PASTIKAN: 'jadwal' bukan 'waktu_kelas'
        'kapasitas',        // PASTIKAN: 'kapasitas' bukan 'kuota'
        'terisi',
        'status',
        'deskripsi'
    ];

    // Cast untuk tipe data
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'terisi' => 'integer',
        'kapasitas' => 'integer',
    ];

    public function jenisKursus()
    {
        return $this->belongsTo(JenisKursus::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'pendaftaran', 'kelas_id', 'student_id');
    }

    // Helper methods
    public function getKuotaTersisaAttribute()
    {
        return $this->kapasitas - $this->terisi;
    }

    public function isPenuh()
    {
        return $this->terisi >= $this->kapasitas;
    }

    public function getStatusLabelAttribute()
    {
        $statusLabels = [
            'draft' => 'Draft',
            'aktif' => 'Aktif',
            'selesai' => 'Selesai',
            'tutup' => 'Tutup',
            'berjalan' => 'Berjalan',
            'buka' => 'Buka'
        ];

        return $statusLabels[$this->status] ?? $this->status;
    }
}