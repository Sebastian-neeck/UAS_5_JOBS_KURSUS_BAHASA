<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'alamat',
        'tanggal_lahir',
        'foto_profil'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'tanggal_lahir' => 'date',
    ];

    // Relasi untuk teacher
    public function kelasYangDiampu()
    {
        return $this->hasMany(Kelas::class, 'teacher_id');
    }

    // Relasi untuk student
    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'student_id');
    }

    // Relasi untuk mendapatkan kelas yang diikuti (student)
    public function kelasYangDiikuti()
    {
        return $this->belongsToMany(Kelas::class, 'pendaftaran', 'student_id', 'kelas_id')
                    ->withPivot('status_pembayaran', 'status_kelulusan', 'nilai_akhir')
                    ->withTimestamps();
    }

    // Scope untuk role
    public function scopeTeachers($query)
    {
        return $query->where('role', 'teacher');
    }

    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    // Cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    // Helper methods
    public function getRoleLabelAttribute()
    {
        $roleLabels = [
            'admin' => 'Administrator',
            'teacher' => 'Pengajar',
            'student' => 'Siswa'
        ];

        return $roleLabels[$this->role] ?? $this->role;
    }

    public function getTotalKelasAttribute()
    {
        if ($this->isTeacher()) {
            return $this->kelasYangDiampu()->count();
        } elseif ($this->isStudent()) {
            return $this->pendaftaran()->count();
        }
        return 0;
    }

    // Untuk teacher: hitung total siswa yang diajari
    public function getTotalSiswaAttribute()
    {
        if ($this->isTeacher()) {
            return $this->kelasYangDiampu()->withCount('pendaftaran')->get()->sum('pendaftaran_count');
        }
        return 0;
    }

    // ⬇️⬇️⬇️ TAMBAHKAN METHOD BARU ⬇️⬇️⬇️
    public function getStatusAktifAttribute()
    {
        return $this->email_verified_at ? 'Aktif' : 'Non-Aktif';
    }
}