<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\JenisKursus;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Helper method untuk validasi admin
    private function checkAdmin()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }
    }

    public function dashboard()
    {
        $this->checkAdmin();
        
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalKelas = Kelas::count();
        $totalPendaftaran = Pendaftaran::count();
        
        // Pendapatan total (hanya yang lunas)
        $totalPendapatan = Pendaftaran::where('status_pembayaran', 'lunas')->sum('total_bayar');
        
        // Pendaftaran terbaru (5 terbaru)
        $recentPendaftaran = Pendaftaran::with(['student', 'kelas.jenisKursus'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTeachers',
            'totalStudents',
            'totalKelas',
            'totalPendaftaran',
            'totalPendapatan',
            'recentPendaftaran'
        ));
    }

    public function teachers()
    {
        $this->checkAdmin();
        
        $teachers = User::where('role', 'teacher')
            ->withCount(['kelasYangDiampu as kelas_count'])
            ->get();
            
        return view('admin.teachers', compact('teachers'));
    }

    public function students()
    {
        $this->checkAdmin();
        
        $students = User::where('role', 'student')
            ->withCount(['pendaftaran as pendaftaran_count'])
            ->get();
            
        return view('admin.students', compact('students'));
    }

    public function deleteTeacher($id)
    {
        $this->checkAdmin();
        
        $user = User::findOrFail($id);
        
        // Cek jika user adalah admin atau bukan teacher
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus admin!');
        }
        
        if ($user->role !== 'teacher') {
            return redirect()->back()->with('error', 'User bukan teacher!');
        }

        $user->delete();
        
        return redirect()->route('admin.teachers')->with('success', 'Teacher berhasil dihapus!');
    }

    public function deleteStudent($id)
    {
        $this->checkAdmin();
        
        $user = User::findOrFail($id);
        
        // Cek jika user adalah admin atau bukan student
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus admin!');
        }
        
        if ($user->role !== 'student') {
            return redirect()->back()->with('error', 'User bukan student!');
        }

        $user->delete();
        
        return redirect()->route('admin.students')->with('success', 'Student berhasil dihapus!');
    }

    public function kelas()
    {
        $this->checkAdmin();
        
        $kelas = Kelas::with(['jenisKursus', 'teacher'])
            ->withCount(['pendaftaran as peserta_count'])
            ->get();
            
        return view('admin.kelas', compact('kelas'));
    }

    public function pendaftaran()
    {
        $this->checkAdmin();
        
        $pendaftaran = Pendaftaran::with(['student', 'kelas.jenisKursus'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.pendaftaran', compact('pendaftaran'));
    }

    public function jenisKursus()
    {
        $this->checkAdmin();
        
        $jenisKursus = JenisKursus::withCount('kelas')->get();
        return view('admin.jenis-kursus', compact('jenisKursus'));
    }

    // Tambahan: Update status pembayaran
    public function updateStatusPembayaran(Request $request, $id)
    {
        $this->checkAdmin();
        
        $request->validate([
            'status_pembayaran' => 'required|in:lunas,pending,gagal',
        ]);
        
        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update([
            'status_pembayaran' => $request->status_pembayaran,
            'tanggal_bayar' => $request->status_pembayaran === 'lunas' ? now() : null,
        ]);
        
        return redirect()->back()->with('success', 'Status pembayaran berhasil diupdate!');
    }

    // ⬇️⬇️⬇️ METHOD BARU: Update User ⬇️⬇️⬇️
    public function updateUser(Request $request, $id)
    {
        $this->checkAdmin();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string',
        ]);
        
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email', 'phone', 'alamat']));
        
        return redirect()->back()->with('success', 'User berhasil diupdate!');
    }
}