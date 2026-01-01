<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\JenisKursus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    // Helper method untuk validasi student
    private function checkStudent()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (auth()->user()->role !== 'student') {
            abort(403, 'Unauthorized access. Student only.');
        }
    }

    public function dashboard()
    {
        $this->checkStudent();
        
        $student = auth()->user();
        $totalKelas = $student->pendaftaran()->count();
        
        // Filter kelas aktif
        $kelasAktif = $student->pendaftaran()
            ->whereHas('kelas', function($query) {
                $query->whereIn('status', ['buka', 'berjalan']);
            })
            ->count();

        return view('student.dashboard', compact('totalKelas', 'kelasAktif'));
    }

    public function kelas()
    {
        $this->checkStudent();
        
        $student = auth()->user();
        
        // Ambil semua pendaftaran student dengan data kelas lengkap
        $pendaftaran = Pendaftaran::where('student_id', $student->id)
            ->with(['kelas.jenisKursus', 'kelas.teacher'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('student.kelas', compact('pendaftaran'));
    }

    public function daftarKelas()
    {
        $this->checkStudent();
        
        // Ambil kelas yang statusnya 'buka' atau 'berjalan' dan belum penuh
        $availableClasses = Kelas::whereIn('status', ['buka', 'berjalan'])
            ->whereColumn('terisi', '<', 'kapasitas')
            ->with(['jenisKursus', 'teacher'])
            ->get();
            
        $jenisKursus = JenisKursus::all();
        
        return view('student.daftar-kelas', compact('availableClasses', 'jenisKursus'));
    }

    public function daftar(Request $request, $id)
    {
        $this->checkStudent();
        
        $kelas = Kelas::with(['jenisKursus'])->findOrFail($id);

        // Cek apakah sudah terdaftar
        $alreadyRegistered = Pendaftaran::where('student_id', auth()->id())
            ->where('kelas_id', $id)
            ->exists();

        if ($alreadyRegistered) {
            return redirect()->route('student.daftar-kelas')
                ->with('error', 'Anda sudah terdaftar di kelas ini!');
        }

        // Cek apakah kelas masih tersedia
        if ($kelas->terisi >= $kelas->kapasitas) {
            return redirect()->route('student.daftar-kelas')
                ->with('error', 'Kelas sudah penuh!');
        }

        // Buat pendaftaran
        $pendaftaran = Pendaftaran::create([
            'student_id' => auth()->id(),
            'kelas_id' => $id,
            'kode_pendaftaran' => 'REG-' . Str::upper(Str::random(8)),
            'tanggal_daftar' => now(),
            'status_pembayaran' => 'pending',
            'total_bayar' => $kelas->jenisKursus->harga,
            'metode_pembayaran' => 'transfer',
            'tanggal_bayar' => null,
            'status_kelulusan' => 'proses',
            'nilai_akhir' => null,
            'persentase_kehadiran' => 0,
            'sertifikat_url' => null,
            'catatan' => null,
        ]);

        // Update jumlah terisi kelas
        $kelas->increment('terisi');
        if ($kelas->terisi >= $kelas->kapasitas) {
            $kelas->update(['status' => 'tutup']);
        }

        return redirect()->route('student.pendaftaran')
            ->with('success', 'Pendaftaran berhasil! Silakan lakukan pembayaran.');
    }

    public function pendaftaran()
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::with(['kelas.jenisKursus', 'kelas.teacher'])
            ->where('student_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.pendaftaran', compact('pendaftaran'));
    }

    public function riwayatKelas()
    {
        $this->checkStudent();
        
        $student = auth()->user();
        
        // Ambil kelas yang sudah selesai
        $riwayat = Pendaftaran::where('student_id', $student->id)
            ->where('status_pembayaran', 'lunas')
            ->whereIn('status_kelulusan', ['lulus', 'tidak lulus'])
            ->with(['kelas.jenisKursus', 'kelas.teacher'])
            ->orderBy('updated_at', 'desc')
            ->get();

        // Calculate total learning hours
        $totalJamBelajar = $riwayat->sum(function($item) {
            return $item->kelas->jenisKursus->durasi_jam ?? 0;
        });

        return view('student.riwayat-kelas', compact('riwayat', 'totalJamBelajar'));
    }
}