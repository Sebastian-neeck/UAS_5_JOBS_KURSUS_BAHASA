<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\JenisKursus;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    // Helper method untuk validasi teacher
    private function checkTeacher()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access. Teacher only.');
        }
    }

    public function dashboard()
    {
        $this->checkTeacher();
        
        $teacher = auth()->user();
        $totalKelas = Kelas::where('teacher_id', $teacher->id)->count();
        $totalPeserta = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->count();
        
        $kelasAktif = Kelas::where('teacher_id', $teacher->id)
            ->whereIn('status', ['buka', 'berjalan'])
            ->count();

        return view('teacher.dashboard', compact('totalKelas', 'totalPeserta', 'kelasAktif'));
    }

    public function kelas()
    {
        $this->checkTeacher();
        
        $teacher = auth()->user();
        $kelas = Kelas::where('teacher_id', $teacher->id)
            ->with(['jenisKursus'])
            ->withCount(['pendaftaran as peserta_count'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $jenisKursus = JenisKursus::all();

        return view('teacher.kelas', compact('kelas', 'jenisKursus'));
    }

    public function createKelas(Request $request)
    {
        $this->checkTeacher();
        
        $request->validate([
            'jenis_kursus_id' => 'required|exists:jenis_kursus,id',
            'nama_kelas' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'jadwal' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:buka,draft,berjalan',
        ]);

        $kelas = Kelas::create([
            'jenis_kursus_id' => $request->jenis_kursus_id,
            'teacher_id' => auth()->id(),
            'nama_kelas' => $request->nama_kelas,
            'kode_kelas' => 'KLS-' . Str::upper(Str::random(8)),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jadwal' => $request->jadwal,
            'kapasitas' => $request->kapasitas,
            'terisi' => 0,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('teacher.kelas')->with('success', 'Kelas berhasil dibuat!');
    }

    public function peserta($kelas_id)
    {
        $this->checkTeacher();
        
        // Pastikan kelas ini milik teacher yang sedang login
        $kelas = Kelas::where('teacher_id', auth()->id())
            ->with('jenisKursus')
            ->findOrFail($kelas_id);
            
        $peserta = Pendaftaran::where('kelas_id', $kelas_id)
            ->with('student')
            ->get();

        return view('teacher.peserta', compact('kelas', 'peserta'));
    }

    // TAMBAHKAN METHOD INI
    public function daftarPeserta()
    {
        $this->checkTeacher();
        
        $teacher = auth()->user();
        
        // Ambil semua peserta dari semua kelas teacher
        $peserta = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->with(['student', 'kelas.jenisKursus'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Group by kelas untuk statistik
        $kelas = Kelas::where('teacher_id', $teacher->id)
            ->withCount('pendaftaran')
            ->get();

        return view('teacher.peserta-daftar', compact('peserta', 'kelas'));
    }
}