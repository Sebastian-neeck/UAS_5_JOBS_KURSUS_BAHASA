<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\JenisKursus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        // Kelas yang belum bayar
        $belumBayar = $student->pendaftaran()
            ->where('status_pembayaran', 'pending')
            ->count();

        return view('student.dashboard', compact('totalKelas', 'kelasAktif', 'belumBayar'));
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

    public function showKelas($id)
    {
        $this->checkStudent();
        
        $kelas = Kelas::with(['jenisKursus', 'teacher', 'pendaftaran' => function($query) {
            $query->where('student_id', auth()->id());
        }])->findOrFail($id);
        
        $isRegistered = $kelas->pendaftaran->isNotEmpty();
        
        return view('student.kelas-show', compact('kelas', 'isRegistered'));
    }

    public function daftarKelas()
    {
        $this->checkStudent();
        
        // Ambil kelas yang statusnya 'buka' atau 'berjalan' dan belum penuh
        $availableClasses = Kelas::whereIn('status', ['buka', 'berjalan'])
            ->whereColumn('terisi', '<', 'kapasitas')
            ->with(['jenisKursus', 'teacher', 'pendaftaran'])
            ->get();
            
        $jenisKursus = JenisKursus::all();
        
        return view('student.daftar-kelas', compact('availableClasses', 'jenisKursus'));
    }

    public function daftar(Request $request, $id)
    {
        $this->checkStudent();
        
        DB::beginTransaction();
        
        try {
            // Ambil kelas dengan semua data yang diperlukan
            $kelas = Kelas::with(['jenisKursus'])
                ->withCount(['pendaftaran as total_peserta'])
                ->findOrFail($id);

            // Cek apakah sudah terdaftar
            $alreadyRegistered = Pendaftaran::where('student_id', auth()->id())
                ->where('kelas_id', $id)
                ->exists();

            if ($alreadyRegistered) {
                return redirect()->route('student.daftar-kelas')
                    ->with('error', 'Anda sudah terdaftar di kelas ini!');
            }

            // Cek apakah kelas masih tersedia
            if ($kelas->total_peserta >= $kelas->kapasitas) {
                return redirect()->route('student.daftar-kelas')
                    ->with('error', 'Kelas sudah penuh!');
            }

            // Gunakan harga dari kelas, bukan jenis kursus
            $hargaYangDigunakan = $kelas->harga > 0 ? $kelas->harga : $kelas->jenisKursus->harga;

            // Buat pendaftaran
            $pendaftaran = Pendaftaran::create([
                'student_id' => auth()->id(),
                'kelas_id' => $id,
                'kode_pendaftaran' => 'REG-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
                'tanggal_daftar' => now(),
                'status_pembayaran' => 'pending',
                'total_bayar' => $hargaYangDigunakan,
                'metode_pembayaran' => null,
                'tanggal_bayar' => null,
                'status_kelulusan' => 'proses',
                'nilai_akhir' => null,
                'persentase_kehadiran' => 0,
                'sertifikat_url' => null,
                'catatan' => null,
            ]);

            // Update jumlah terisi kelas
            $kelas->increment('terisi');
            
            // Cek jika kelas sudah penuh
            if ($kelas->terisi >= $kelas->kapasitas) {
                $kelas->update(['status' => 'tutup']);
            }

            DB::commit();

            return redirect()->route('student.pendaftaran')
                ->with('success', 'Pendaftaran berhasil! Kode pendaftaran: ' . $pendaftaran->kode_pendaftaran . 
                      '. Silakan lakukan pembayaran sebesar Rp ' . number_format($hargaYangDigunakan, 0, ',', '.'));
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('student.daftar-kelas')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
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

    public function showPendaftaran($id)
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::with(['kelas.jenisKursus', 'kelas.teacher'])
            ->where('student_id', auth()->id())
            ->findOrFail($id);

        return view('student.pendaftaran-show', compact('pendaftaran'));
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

        // Hitung sertifikat
        $totalSertifikat = $riwayat->where('status_kelulusan', 'lulus')->count();

        // Hitung total investasi
        $totalInvestasi = $riwayat->sum('total_bayar');

        return view('student.riwayat-kelas', compact('riwayat', 'totalJamBelajar', 'totalSertifikat', 'totalInvestasi'));
    }

    public function uploadBuktiPembayaran(Request $request, $id)
    {
        $this->checkStudent();
        
        $request->validate([
            'metode_pembayaran' => 'required|string|max:50',
            'tanggal_bayar' => 'required|date',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        try {
            $pendaftaran = Pendaftaran::where('student_id', auth()->id())
                ->findOrFail($id);
            
            // Upload file
            if ($request->hasFile('bukti_pembayaran')) {
                $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
                
                $pendaftaran->update([
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'tanggal_bayar' => $request->tanggal_bayar,
                    'bukti_transfer' => $path,
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'catatan' => 'Bukti pembayaran telah diupload. Menunggu verifikasi teacher.',
                ]);
            }
            
            return redirect()->route('student.pendaftaran')
                ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi teacher.');
            
        } catch (\Exception $e) {
            \Log::error("Error uploadBuktiPembayaran: " . $e->getMessage());
            return redirect()->route('student.pendaftaran')
                ->with('error', 'Gagal mengupload bukti pembayaran. Silakan coba lagi.');
        }
    }

    public function pembayaran()
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::with(['kelas.jenisKursus', 'kelas.teacher'])
            ->where('student_id', auth()->id())
            ->whereIn('status_pembayaran', ['pending', 'menunggu_verifikasi'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.pembayaran', compact('pendaftaran'));
    }

    public function showPembayaran($id)
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::with(['kelas.jenisKursus', 'kelas.teacher'])
            ->where('student_id', auth()->id())
            ->findOrFail($id);

        return view('student.pembayaran-show', compact('pendaftaran'));
    }

    public function generateInvoice($id)
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::with(['kelas.jenisKursus', 'kelas.teacher', 'student'])
            ->where('student_id', auth()->id())
            ->findOrFail($id);

        return view('student.invoice', compact('pendaftaran'));
    }

    public function progress($kelas_id)
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::with(['kelas.jenisKursus', 'kelas.teacher'])
            ->where('student_id', auth()->id())
            ->where('kelas_id', $kelas_id)
            ->firstOrFail();

        return view('student.progress', compact('pendaftaran'));
    }

    public function downloadSertifikat($id)
    {
        $this->checkStudent();
        
        $pendaftaran = Pendaftaran::where('student_id', auth()->id())
            ->where('id', $id)
            ->where('status_kelulusan', 'lulus')
            ->whereNotNull('sertifikat_url')
            ->firstOrFail();

        // Logic untuk download sertifikat
        if (Storage::exists($pendaftaran->sertifikat_url)) {
            return Storage::download($pendaftaran->sertifikat_url);
        }

        return redirect()->back()->with('error', 'Sertifikat tidak ditemukan.');
    }

    public function materi()
    {
        $this->checkStudent();
        return view('student.materi');
    }

    public function showMateri($id)
    {
        $this->checkStudent();
        return view('student.materi-show', ['id' => $id]);
    }

    public function tugas()
    {
        $this->checkStudent();
        return view('student.tugas');
    }

    public function showTugas($id)
    {
        $this->checkStudent();
        return view('student.tugas-show', ['id' => $id]);
    }

    public function submitTugas(Request $request, $id)
    {
        $this->checkStudent();
        
        $request->validate([
            'file_tugas' => 'required|file|max:10240',
        ]);

        // Logic untuk submit tugas
        return redirect()->back()->with('success', 'Tugas berhasil dikumpulkan.');
    }

    public function notifikasi()
    {
        $this->checkStudent();
        $notifikasi = [];
        return view('student.notifikasi', compact('notifikasi'));
    }

    public function markAsRead($id)
    {
        $this->checkStudent();
        return redirect()->back()->with('success', 'Notifikasi ditandai sebagai sudah dibaca.');
    }
}