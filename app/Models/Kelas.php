<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_kursus_id',
        'teacher_id',
        'nama_kelas',
        'kode_kelas',
        'harga',
        'payment_method',
        'payment_account',
        'payment_instructions',
        'tanggal_mulai',
        'tanggal_selesai',
        'jadwal',
        'kapasitas',
        'terisi',
        'status',
        'deskripsi'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'terisi' => 'integer',
        'kapasitas' => 'integer',
        'harga' => 'decimal:2',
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
        return $this->belongsToMany(User::class, 'pendaftaran', 'kelas_id', 'student_id')
                    ->withPivot('status_pembayaran', 'status_kelulusan', 'nilai_akhir');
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
            'buka' => 'Buka Pendaftaran',
            'berjalan' => 'Sedang Berjalan',
            'selesai' => 'Selesai',
            'tutup' => 'Tutup'
        ];

        return $statusLabels[$this->status] ?? $this->status;
    }

    public function getJadwalFormattedAttribute()
    {
        if (!$this->jadwal) return '-';
        
        try {
            $time = Carbon::createFromFormat('H:i:s', $this->jadwal);
            return $time->format('H:i');
        } catch (\Exception $e) {
            return $this->jadwal;
        }
    }

    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getPaymentMethodLabelAttribute()
    {
        $methods = [
            'transfer' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'qris' => 'QRIS',
            'cash' => 'Tunai',
            'lainnya' => 'Lainnya'
        ];

        return $methods[$this->payment_method] ?? $this->payment_method;
    }

    public function hasPaymentInfo()
    {
        return !empty($this->payment_method) && !empty($this->payment_account);
    }

    // TAMBAHAN: Get pendaftaran yang menunggu verifikasi
    public function pendaftaranMenungguVerifikasi()
    {
        return $this->pendaftaran()->where('status_pembayaran', 'menunggu_verifikasi')->get();
    }

    // TAMBAHAN: Cek apakah bisa mengubah harga
    public function canEditHarga()
    {
        return in_array($this->status, ['draft', 'buka']) && $this->pendaftaran()->count() == 0;
    }

    // TAMBAHAN: Format durasi kursus
    public function getDurasiKursusAttribute()
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) return '-';
        
        $mulai = Carbon::parse($this->tanggal_mulai);
        $selesai = Carbon::parse($this->tanggal_selesai);
        
        return $mulai->diffInDays($selesai) . ' hari';
    }
}