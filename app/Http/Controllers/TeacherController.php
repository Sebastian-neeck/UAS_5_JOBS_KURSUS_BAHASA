<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\JenisKursus;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $teacher = auth()->user();
        $totalKelas = Kelas::where('teacher_id', $teacher->id)->count();
        
        $totalPendaftaran = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->count();
        
        $pendaftaranPending = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->whereIn('status_pembayaran', ['pending', 'menunggu_bukti'])->count();
        
        $pendaftaranMenungguVerifikasi = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->where('status_pembayaran', 'menunggu_verifikasi')->count();
        
        $pendaftaranLunas = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->where('status_pembayaran', 'lunas')->count();
        
        $pendaftaranDitolak = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->where('status_pembayaran', 'ditolak')->count();

        $kelasTerbaru = Kelas::where('teacher_id', $teacher->id)
            ->withCount(['pendaftaran'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('teacher.dashboard', compact(
            'totalKelas', 
            'totalPendaftaran',
            'pendaftaranPending',
            'pendaftaranMenungguVerifikasi',
            'pendaftaranLunas',
            'pendaftaranDitolak',
            'kelasTerbaru'
        ));
    }

    public function kelas()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $teacher = auth()->user();
        $kelas = Kelas::where('teacher_id', $teacher->id)
            ->with(['jenisKursus'])
            ->withCount(['pendaftaran as peserta_count'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $jenisKursus = JenisKursus::all();

        return view('teacher.kelas', compact('kelas', 'jenisKursus'));
    }

    public function showKelas($id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $kelas = Kelas::where('teacher_id', auth()->id())
            ->with(['jenisKursus', 'pendaftaran.student'])
            ->findOrFail($id);
            
        return view('teacher.kelas-show', compact('kelas'));
    }

    public function editKelas($id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $kelas = Kelas::where('teacher_id', auth()->id())
            ->findOrFail($id);
            
        $jenisKursus = JenisKursus::all();
        
        return view('teacher.kelas-edit', compact('kelas', 'jenisKursus'));
    }

    public function createKelas(Request $request)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate([
            'jenis_kursus_id' => 'required|exists:jenis_kursus,id',
            'nama_kelas' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'payment_method' => 'required|in:transfer,e_wallet,qris,cash,lainnya',
            'payment_account' => 'required|string|max:500',
            'payment_instructions' => 'nullable|string|max:1000',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'jadwal' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,buka,berjalan,selesai,tutup',
        ]);

        try {
            $kelas = Kelas::create([
                'jenis_kursus_id' => $request->jenis_kursus_id,
                'teacher_id' => auth()->id(),
                'nama_kelas' => $request->nama_kelas,
                'kode_kelas' => 'KLS-' . date('Ymd') . '-' . Str::upper(Str::random(4)),
                'harga' => $request->harga,
                'payment_method' => $request->payment_method,
                'payment_account' => $request->payment_account,
                'payment_instructions' => $request->payment_instructions,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jadwal' => $request->jadwal,
                'kapasitas' => $request->kapasitas,
                'terisi' => 0,
                'status' => $request->status,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->route('teacher.kelas')
                ->with('success', 'Kelas berhasil dibuat! Kode: ' . $kelas->kode_kelas);
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat kelas: ' . $e->getMessage());
        }
    }

    public function updateKelas(Request $request, $id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate([
            'jenis_kursus_id' => 'required|exists:jenis_kursus,id',
            'nama_kelas' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after:tanggal_mulai',
            'jadwal' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:draft,buka,berjalan,selesai,tutup',
        ]);

        try {
            $kelas = Kelas::where('teacher_id', auth()->id())
                ->findOrFail($id);
            
            if ($request->kapasitas < $kelas->terisi) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Kapasitas tidak boleh kurang dari jumlah peserta yang sudah terdaftar (' . $kelas->terisi . ')');
            }
            
            $kelas->update([
                'jenis_kursus_id' => $request->jenis_kursus_id,
                'nama_kelas' => $request->nama_kelas,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'jadwal' => $request->jadwal,
                'kapasitas' => $request->kapasitas,
                'status' => $request->status,
                'deskripsi' => $request->deskripsi,
            ]);

            return redirect()->route('teacher.kelas.show', $kelas->id)
                ->with('success', 'Kelas berhasil diperbarui!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kelas: ' . $e->getMessage());
        }
    }

    public function peserta($kelas_id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $kelas = Kelas::where('teacher_id', auth()->id())
            ->with(['jenisKursus', 'teacher'])
            ->findOrFail($kelas_id);
            
        $peserta = Pendaftaran::where('kelas_id', $kelas_id)
            ->with('student')
            ->orderBy('status_pembayaran', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('teacher.peserta', compact('kelas', 'peserta'));
    }

    public function daftarPeserta()
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $teacher = auth()->user();
        
        $peserta = Pendaftaran::whereHas('kelas', function($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->with(['student', 'kelas.jenisKursus'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $pendingCount = $peserta->whereIn('status_pembayaran', ['pending', 'menunggu_bukti'])->count();
        $menungguVerifikasi = $peserta->where('status_pembayaran', 'menunggu_verifikasi')->count();
        $lunasCount = $peserta->where('status_pembayaran', 'lunas')->count();
        $ditolakCount = $peserta->where('status_pembayaran', 'ditolak')->count();

        return view('teacher.peserta-daftar', compact(
            'peserta', 
            'pendingCount',
            'menungguVerifikasi',
            'lunasCount',
            'ditolakCount'
        ));
    }

    public function viewBuktiTransfer($id)
    {
        if (auth()->user()->role !== 'teacher') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }
        
        try {
            $pendaftaran = Pendaftaran::with(['kelas', 'student'])
                ->whereHas('kelas', function($query) {
                    $query->where('teacher_id', auth()->id());
                })
                ->findOrFail($id);
            
            if (!$pendaftaran->bukti_transfer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada bukti transfer'
                ]);
            }
            
            $imagePath = $pendaftaran->bukti_transfer;
            $fullPath = storage_path('app/public/' . $imagePath);
            
            if (!file_exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File bukti transfer tidak ditemukan'
                ]);
            }
            
            $imageUrl = asset('storage/' . $imagePath);
            
            return response()->json([
                'success' => true,
                'image_url' => $imageUrl,
                'data' => [
                    'nama_siswa' => $pendaftaran->student->name,
                    'kelas' => $pendaftaran->kelas->nama_kelas,
                    'jumlah_bayar' => 'Rp ' . number_format($pendaftaran->total_bayar, 0, ',', '.'),
                    'tanggal_bayar' => $pendaftaran->tanggal_bayar ? date('d/m/Y', strtotime($pendaftaran->tanggal_bayar)) : '-',
                    'metode_pembayaran' => $pendaftaran->metode_pembayaran,
                    'status' => $pendaftaran->status_pembayaran,
                    'kode_pendaftaran' => $pendaftaran->kode_pendaftaran,
                ]
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem'
            ], 500);
        }
    }

    public function verifikasiPembayaran(Request $request, $id)
    {
        // Log request untuk debugging
        \Log::info('Verifikasi Pembayaran Request:', [
            'id' => $id,
            'action' => $request->action,
            'user_id' => auth()->id(),
            'user_role' => auth()->user()->role,
            'all_data' => $request->all()
        ]);
        
        // Simple validation
        if (!in_array($request->action, ['terima', 'tolak'])) {
            return response()->json([
                'success' => false,
                'message' => 'Aksi tidak valid'
            ], 400);
        }
        
        try {
            $pendaftaran = Pendaftaran::with(['kelas', 'student'])
                ->whereHas('kelas', function($query) {
                    $query->where('teacher_id', auth()->id());
                })
                ->findOrFail($id);
            
            \Log::info('Pendaftaran ditemukan:', [
                'status_sebelum' => $pendaftaran->status_pembayaran,
                'kelas_id' => $pendaftaran->kelas_id,
                'student_id' => $pendaftaran->student_id
            ]);
            
            $newStatus = $request->action === 'terima' ? 'lunas' : 'ditolak';
            
            $pendaftaran->update([
                'status_pembayaran' => $newStatus,
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'catatan' => $request->catatan ?? 'Verifikasi oleh ' . auth()->user()->name . ' pada ' . now()->format('d/m/Y H:i'),
            ]);
            
            \Log::info('Status berhasil diupdate:', [
                'status_setelah' => $pendaftaran->status_pembayaran
            ]);
            
            return response()->json([
                'success' => true,
                'message' => $request->action === 'terima' ? 'Pembayaran berhasil diverifikasi!' : 'Pembayaran ditolak!',
                'data' => [
                    'status_pembayaran' => $pendaftaran->status_pembayaran,
                    'verified_at' => $pendaftaran->verified_at ? $pendaftaran->verified_at->format('d/m/Y H:i') : null,
                ]
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Pendaftaran tidak ditemukan: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data pendaftaran tidak ditemukan'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('Error verifikasi: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateNilai(Request $request, $id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate([
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'persentase_kehadiran' => 'required|integer|min:0|max:100',
            'status_kelulusan' => 'required|in:proses,lulus,tidak lulus',
            'catatan' => 'nullable|string|max:500',
        ]);
        
        try {
            $pendaftaran = Pendaftaran::with('kelas')
                ->whereHas('kelas', function($query) {
                    $query->where('teacher_id', auth()->id());
                })
                ->findOrFail($id);
            
            $pendaftaran->update([
                'nilai_akhir' => $request->nilai_akhir,
                'persentase_kehadiran' => $request->persentase_kehadiran,
                'status_kelulusan' => $request->status_kelulusan,
                'catatan' => $request->catatan ?? $pendaftaran->catatan,
            ]);
            
            return redirect()->back()->with('success', 'Nilai berhasil diupdate!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function deleteKelas($id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        try {
            $kelas = Kelas::where('teacher_id', auth()->id())
                ->findOrFail($id);
            
            if ($kelas->terisi > 0) {
                return redirect()->back()->with('error', 'Tidak dapat menghapus kelas yang sudah ada peserta!');
            }
            
            Pendaftaran::where('kelas_id', $id)->delete();
            $kelas->delete();
            
            return redirect()->route('teacher.kelas')->with('success', 'Kelas berhasil dihapus!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function updatePaymentInfo(Request $request, $id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate([
            'harga' => 'required|numeric|min:0',
            'payment_method' => 'required|in:transfer,e_wallet,qris,cash,lainnya',
            'payment_account' => 'required|string|max:500',
            'payment_instructions' => 'nullable|string|max:1000',
        ]);
        
        try {
            $kelas = Kelas::where('teacher_id', auth()->id())
                ->findOrFail($id);
            
            $kelas->update([
                'harga' => $request->harga,
                'payment_method' => $request->payment_method,
                'payment_account' => $request->payment_account,
                'payment_instructions' => $request->payment_instructions,
            ]);
            
            return redirect()->back()->with('success', 'Informasi pembayaran berhasil diupdate!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function exportPeserta($kelas_id)
    {
        if (auth()->user()->role !== 'teacher') {
            abort(403, 'Unauthorized access.');
        }
        
        $kelas = Kelas::where('teacher_id', auth()->id())
            ->findOrFail($kelas_id);
            
        $peserta = Pendaftaran::where('kelas_id', $kelas_id)
            ->with('student')
            ->get();
            
        $filename = 'peserta_' . $kelas->kode_kelas . '_' . date('Ymd') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($peserta) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama', 'Email', 'No. Telepon', 'Status Pembayaran', 'Nilai', 'Kehadiran', 'Status Kelulusan']);
            
            foreach ($peserta as $p) {
                fputcsv($file, [
                    $p->student->name,
                    $p->student->email,
                    $p->student->phone,
                    $p->status_pembayaran,
                    $p->nilai_akhir ?? '-',
                    $p->persentase_kehadiran . '%',
                    $p->status_kelulusan
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}