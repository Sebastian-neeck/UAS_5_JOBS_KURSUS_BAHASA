<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $fillable = [
        'student_id',
        'kelas_id',
        'kode_pendaftaran',
        'tanggal_daftar',
        'status_pembayaran',
        'total_bayar',
        'metode_pembayaran',
        'tanggal_bayar',
        'status_kelulusan',     // DITAMBAHKAN
        'nilai_akhir',          // DITAMBAHKAN
        'persentase_kehadiran', // DITAMBAHKAN
        'sertifikat_url',       // DITAMBAHKAN
        'catatan'
    ];

    // Cast tanggal ke Carbon instance
    protected $casts = [
        'tanggal_daftar' => 'date',
        'tanggal_bayar' => 'date',
        'total_bayar' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'persentase_kehadiran' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    // Helper methods
    public function getStatusPembayaranLabelAttribute()
    {
        $statusLabels = [
            'pending' => 'Pending',
            'lunas' => 'Lunas',
            'gagal' => 'Gagal'
        ];

        return $statusLabels[$this->status_pembayaran] ?? $this->status_pembayaran;
    }

    public function getStatusKelulusanLabelAttribute()
    {
        $statusLabels = [
            'proses' => 'Proses',
            'lulus' => 'Lulus',
            'tidak lulus' => 'Tidak Lulus'
        ];

        return $statusLabels[$this->status_kelulusan] ?? $this->status_kelulusan;
    }

    public function isLunas()
    {
        return $this->status_pembayaran === 'lunas';
    }

    public function isLulus()
    {
        return $this->status_kelulusan === 'lulus';
    }

    public function getTotalBayarFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }
}