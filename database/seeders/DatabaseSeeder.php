<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\JenisKursus;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key checks
        Schema::disableForeignKeyConstraints();
        
        // Hapus semua data dari tabel
        Pendaftaran::truncate();
        Kelas::truncate();
        JenisKursus::truncate();
        User::truncate();
        
        // Aktifkan kembali foreign key checks
        Schema::enableForeignKeyConstraints();
        
        // Buat admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@kursus.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'alamat' => 'Jl. Admin No. 1, Jakarta',
        ]);

        // Buat 3 teachers
        $teachers = [
            [
                'name' => 'Prof. Sarah Johnson',
                'email' => 'sarah@teacher.com',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'phone' => '081122334455',
                'alamat' => 'Jl. Pendidikan No. 10, Bandung',
                'tanggal_lahir' => '1985-05-15',
            ],
            [
                'name' => 'Dr. Ahmad Wijaya',
                'email' => 'ahmad@teacher.com',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'phone' => '081233445566',
                'alamat' => 'Jl. Guru No. 25, Surabaya',
                'tanggal_lahir' => '1988-08-20',
            ],
            [
                'name' => 'Ms. Lisa Chen',
                'email' => 'lisa@teacher.com',
                'password' => Hash::make('password123'),
                'role' => 'teacher',
                'phone' => '081344556677',
                'alamat' => 'Jl. Mandarin No. 5, Jakarta',
                'tanggal_lahir' => '1990-12-10',
            ]
        ];

        foreach ($teachers as $teacher) {
            User::create($teacher);
        }

        // Buat 10 students untuk testing
        $students = [];
        for ($i = 1; $i <= 10; $i++) {
            $students[] = [
                'name' => "Student $i",
                'email' => "student$i@kursus.com",
                'password' => Hash::make('password123'),
                'role' => 'student',
                'phone' => '0815' . rand(10000000, 99999999),
                'alamat' => "Jl. Student No. $i, Jakarta",
                'tanggal_lahir' => '200' . rand(0, 2) . '-' . rand(1, 12) . '-' . rand(1, 28),
            ];
        }

        foreach ($students as $student) {
            User::create($student);
        }

        // Buat jenis kursus
        $jenisKursus = [
            [
                'nama' => 'Bahasa Inggris Dasar',
                'deskripsi' => 'Kursus bahasa Inggris untuk pemula dengan fokus percakapan sehari-hari',
                'level' => 'Pemula',
                'harga' => 1500000.00,
                'durasi_jam' => 40,
            ],
            [
                'nama' => 'Bahasa Inggris Bisnis',
                'deskripsi' => 'Kursus bahasa Inggris untuk kebutuhan profesional dan bisnis',
                'level' => 'Menengah',
                'harga' => 2500000.00,
                'durasi_jam' => 60,
            ],
            [
                'nama' => 'Bahasa Mandarin Dasar',
                'deskripsi' => 'Pengenalan bahasa Mandarin dengan pembelajaran interaktif',
                'level' => 'Pemula',
                'harga' => 2000000.00,
                'durasi_jam' => 48,
            ],
            [
                'nama' => 'Bahasa Jepang Dasar',
                'deskripsi' => 'Belajar bahasa Jepang dari hiragana, katakana, hingga percakapan dasar',
                'level' => 'Pemula',
                'harga' => 1800000.00,
                'durasi_jam' => 45,
            ],
            [
                'nama' => 'TOEFL Preparation',
                'deskripsi' => 'Persiapan tes TOEFL dengan strategi dan latihan soal',
                'level' => 'Lanjutan',
                'harga' => 3000000.00,
                'durasi_jam' => 80,
            ],
            [
                'nama' => 'Bahasa Korea Dasar',
                'deskripsi' => 'Belajar bahasa Korea untuk pemula dengan fokus pada Hangul',
                'level' => 'Pemula',
                'harga' => 1700000.00,
                'durasi_jam' => 42,
            ],
        ];

        // Simpan jenis kursus untuk referensi harga
        $jenisKursusModels = [];
        foreach ($jenisKursus as $kursus) {
            $jenisKursusModels[] = JenisKursus::create($kursus);
        }

        // Buat kelas untuk setiap teacher - TAMBAHKAN FIELD HARGA
        $kelasData = [
            // Kelas untuk Sarah Johnson (teacher 1 - user id 2)
            [
                'jenis_kursus_id' => 1,
                'teacher_id' => 2,
                'nama_kelas' => 'English Basic Morning Class',
                'kode_kelas' => 'ENG-BASIC-001',
                'harga' => 1500000.00, // TAMBAHKAN HARGA
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 1234567890 a.n. Sarah Johnson',
                'payment_instructions' => 'Transfer sebelum 3 hari kerja setelah pendaftaran',
                'tanggal_mulai' => now()->addDays(10)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(10 + 60)->format('Y-m-d'),
                'jadwal' => '08:00:00',
                'kapasitas' => 20,
                'terisi' => 0,
                'status' => 'buka',
                'deskripsi' => 'Kelas pagi untuk pemula bahasa Inggris',
            ],
            [
                'jenis_kursus_id' => 2,
                'teacher_id' => 2,
                'nama_kelas' => 'Business English Intensive',
                'kode_kelas' => 'BUS-ENG-001',
                'harga' => 2500000.00, // TAMBAHKAN HARGA
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 2345678901 a.n. Sarah Johnson',
                'payment_instructions' => 'Transfer maksimal 7 hari setelah pendaftaran',
                'tanggal_mulai' => now()->addDays(5)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(5 + 90)->format('Y-m-d'),
                'jadwal' => '18:00:00',
                'kapasitas' => 15,
                'terisi' => 0,
                'status' => 'berjalan',
                'deskripsi' => 'Kelas intensif bahasa Inggris bisnis',
            ],

            // Kelas untuk Ahmad Wijaya (teacher 2 - user id 3)
            [
                'jenis_kursus_id' => 3,
                'teacher_id' => 3,
                'nama_kelas' => 'Mandarin Pemula',
                'kode_kelas' => 'MAND-BASIC-001',
                'harga' => 2000000.00, // TAMBAHKAN HARGA
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 3456789012 a.n. Ahmad Wijaya',
                'payment_instructions' => 'Transfer ke rekening di atas, konfirmasi via WhatsApp',
                'tanggal_mulai' => now()->addDays(15)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(15 + 90)->format('Y-m-d'),
                'jadwal' => '09:00:00',
                'kapasitas' => 25,
                'terisi' => 0,
                'status' => 'buka',
                'deskripsi' => 'Kelas bahasa Mandarin untuk pemula',
            ],
            [
                'jenis_kursus_id' => 5,
                'teacher_id' => 3,
                'nama_kelas' => 'TOEFL Masterclass',
                'kode_kelas' => 'TOEFL-001',
                'harga' => 3000000.00, // TAMBAHKAN HARGA
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 4567890123 a.n. Ahmad Wijaya',
                'payment_instructions' => 'Pembayaran bisa dicicil 2x',
                'tanggal_mulai' => now()->addDays(20)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(20 + 120)->format('Y-m-d'),
                'jadwal' => '16:00:00',
                'kapasitas' => 12,
                'terisi' => 0,
                'status' => 'berjalan',
                'deskripsi' => 'Kelas persiapan TOEFL dengan garansi skor 550+',
            ],

            // Kelas untuk Lisa Chen (teacher 3 - user id 4)
            [
                'jenis_kursus_id' => 4,
                'teacher_id' => 4,
                'nama_kelas' => 'Japanese Basic Course',
                'kode_kelas' => 'JPN-BASIC-001',
                'harga' => 1800000.00, // TAMBAHKAN HARGA
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 5678901234 a.n. Lisa Chen',
                'payment_instructions' => 'Transfer full sebelum kelas dimulai',
                'tanggal_mulai' => now()->addDays(7)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(7 + 90)->format('Y-m-d'),
                'jadwal' => '10:00:00',
                'kapasitas' => 18,
                'terisi' => 0,
                'status' => 'selesai',
                'deskripsi' => 'Belajar bahasa Jepang dari dasar',
            ],
            [
                'jenis_kursus_id' => 3,
                'teacher_id' => 4,
                'nama_kelas' => 'Mandarin Conversation',
                'kode_kelas' => 'MAND-CONV-001',
                'harga' => 2200000.00, // HARGA BISA BERBEDA DARI JENIS KURSUS
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 6789012345 a.n. Lisa Chen',
                'payment_instructions' => 'Diskon 10% untuk pendaftaran kelompok',
                'tanggal_mulai' => now()->addDays(30)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(30 + 90)->format('Y-m-d'),
                'jadwal' => '19:00:00',
                'kapasitas' => 20,
                'terisi' => 0,
                'status' => 'buka',
                'deskripsi' => 'Kelas percakapan bahasa Mandarin',
            ],
            [
                'jenis_kursus_id' => 6,
                'teacher_id' => 4,
                'nama_kelas' => 'Korean Language Basic',
                'kode_kelas' => 'KOR-BASIC-001',
                'harga' => 1700000.00, // TAMBAHKAN HARGA
                'payment_method' => 'transfer',
                'payment_account' => 'BCA 7890123456 a.n. Lisa Chen',
                'payment_instructions' => 'Early bird discount 15% sebelum tanggal mulai',
                'tanggal_mulai' => now()->addDays(3)->format('Y-m-d'),
                'tanggal_selesai' => now()->addDays(3 + 84)->format('Y-m-d'),
                'jadwal' => '14:00:00',
                'kapasitas' => 22,
                'terisi' => 0,
                'status' => 'buka',
                'deskripsi' => 'Belajar bahasa Korea untuk pemula',
            ],
        ];

        foreach ($kelasData as $kelas) {
            Kelas::create($kelas);
        }

        // Buat pendaftaran untuk setiap student - DIUPDATE DENGAN HARGA KELAS
        $allStudents = User::where('role', 'student')->get();
        $allKelas = Kelas::all();
        
        $statusPembayaran = ['pending', 'lunas', 'gagal'];
        $statusKelulusan = ['lulus', 'tidak lulus', 'proses'];
        $metodePembayaran = ['transfer', 'virtual_account', 'credit_card', 'cash'];
        
        foreach ($allStudents as $student) {
            // Setiap student daftar ke 2-4 kelas random
            $randomKelas = $allKelas->random(rand(2, 4));
            
            foreach ($randomKelas as $kelas) {
                $status = $statusPembayaran[array_rand($statusPembayaran)];
                $kelulusan = $statusKelulusan[array_rand($statusKelulusan)];
                
                // Gunakan harga dari kelas, bukan jenis kursus
                $hargaKelas = $kelas->harga > 0 ? $kelas->harga : $kelas->jenisKursus->harga;
                
                Pendaftaran::create([
                    'student_id' => $student->id,
                    'kelas_id' => $kelas->id,
                    'kode_pendaftaran' => 'REG-' . Str::upper(Str::random(8)),
                    'tanggal_daftar' => now()->subDays(rand(1, 60)),
                    'status_pembayaran' => $status,
                    'total_bayar' => $hargaKelas, // GUNAKAN HARGA KELAS
                    'metode_pembayaran' => $status == 'lunas' ? $metodePembayaran[array_rand($metodePembayaran)] : null,
                    'tanggal_bayar' => $status == 'lunas' ? now()->subDays(rand(1, 30)) : null,
                    'status_kelulusan' => $kelulusan,
                    'nilai_akhir' => $kelulusan == 'lulus' ? rand(75, 95) : ($kelulusan == 'tidak lulus' ? rand(40, 65) : null),
                    'persentase_kehadiran' => $kelulusan == 'lulus' ? rand(80, 100) : ($kelulusan == 'tidak lulus' ? rand(50, 79) : rand(60, 100)),
                    'sertifikat_url' => $kelulusan == 'lulus' && rand(0, 1) ? 'certificates/' . Str::random(10) . '.pdf' : null,
                    'bukti_transfer' => $status == 'lunas' ? 'bukti-transfer/' . Str::random(10) . '.jpg' : null,
                    'verified_at' => $status == 'lunas' ? now()->subDays(rand(1, 10)) : null,
                    'verified_by' => $status == 'lunas' ? 1 : null,
                    'catatan' => $kelulusan == 'tidak lulus' ? 'Perlu remedial' : ($status == 'gagal' ? 'Pembayaran gagal' : null),
                ]);
                
                // Update terisi kelas
                $kelas->increment('terisi');
                if ($kelas->terisi >= $kelas->kapasitas) {
                    $kelas->update(['status' => 'tutup']);
                }
            }
        }
        
        $this->command->info('Seeder berhasil dijalankan!');
        $this->command->info('Admin login: admin@kursus.com / password123');
        $this->command->info('Teacher login: sarah@teacher.com / password123');
        $this->command->info('Student login: student1@kursus.com / password123');
    }
}