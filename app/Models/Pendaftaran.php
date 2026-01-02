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
        'status_kelulusan',
        'nilai_akhir',
        'persentase_kehadiran',
        'sertifikat_url',
        'bukti_transfer',       // TAMBAHAN BARU
        'verified_at',          // TAMBAHAN BARU
        'verified_by',          // TAMBAHAN BARU
        'catatan'
    ];

    protected $casts = [
        'tanggal_daftar' => 'datetime',
        'tanggal_bayar' => 'datetime',
        'verified_at' => 'datetime',    // TAMBAHAN BARU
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

    // TAMBAHAN: Relasi dengan verifier
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Helper methods
    public function getStatusPembayaranLabelAttribute()
{
    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
        'gagal' => 'Gagal',
        'expired' => 'Kadaluarsa'
    ];

    return $statusLabels[$this->status_pembayaran] ?? $this->status_pembayaran;
}

    public function getStatusKelulusanLabelAttribute()
    {
        $statusLabels = [
            'proses' => 'Dalam Proses',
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

    // TAMBAHAN: Cek apakah menunggu verifikasi
    public function isMenungguVerifikasi()
    {
        return $this->status_pembayaran === 'menunggu_verifikasi';
    }

    public function getTotalBayarFormattedAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }

    public function getTanggalDaftarFormattedAttribute()
    {
        return $this->tanggal_daftar ? Carbon::parse($this->tanggal_daftar)->format('d/m/Y') : '-';
    }

    public function getTanggalBayarFormattedAttribute()
    {
        return $this->tanggal_bayar ? Carbon::parse($this->tanggal_bayar)->format('d/m/Y') : '-';
    }

    // TAMBAHAN: Format tanggal verifikasi
    public function getVerifiedAtFormattedAttribute()
    {
        return $this->verified_at ? Carbon::parse($this->verified_at)->format('d/m/Y H:i') : '-';
    }

    public function getNilaiColorAttribute()
    {
        if ($this->nilai_akhir >= 75) return 'success';
        if ($this->nilai_akhir >= 60) return 'warning';
        return 'danger';
    }

    public function getKehadiranColorAttribute()
    {
        if ($this->persentase_kehadiran >= 80) return 'success';
        if ($this->persentase_kehadiran >= 60) return 'warning';
        return 'danger';
    }

    public function getStatusPembayaranColorAttribute()
{
    $colors = [
        'pending' => 'warning',
        'menunggu_verifikasi' => 'info',
        'lunas' => 'success',
        'ditolak' => 'danger',
        'gagal' => 'danger',
        'expired' => 'secondary'
    ];

    return $colors[$this->status_pembayaran] ?? 'secondary';
}

    public function getStatusKelulusanColorAttribute()
    {
        return [
            'proses' => 'warning',
            'lulus' => 'success',
            'tidak lulus' => 'danger'
        ][$this->status_kelulusan] ?? 'secondary';
    }

    // TAMBAHAN: Scope untuk query
    public function scopeMenungguVerifikasi($query)
    {
        return $query->where('status_pembayaran', 'menunggu_verifikasi');
    }

    public function scopeTerverifikasi($query)
    {
        return $query->whereNotNull('verified_at');
    }
}