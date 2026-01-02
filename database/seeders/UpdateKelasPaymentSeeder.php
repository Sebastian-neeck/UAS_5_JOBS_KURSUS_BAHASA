<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\JenisKursus;
use App\Models\User;

class UpdateKelasPaymentSeeder extends Seeder
{
    public function run(): void
    {
        $jenisKursus = JenisKursus::all();
        $teachers = User::where('role', 'teacher')->get();
        
        // Data rekening bank untuk setiap teacher
        $bankAccounts = [
            'BCA' => '7770001234',
            'BRI' => '1234567890',
            'Mandiri' => '8881234567',
            'BNI' => '5554321000'
        ];
        
        $banks = array_keys($bankAccounts);
        
        foreach ($jenisKursus as $jenis) {
            $kelas = Kelas::where('jenis_kursus_id', $jenis->id)->get();
            
            foreach ($kelas as $kelasItem) {
                $teacher = $teachers->find($kelasItem->teacher_id);
                
                if ($teacher) {
                    $selectedBank = $banks[array_rand($banks)];
                    $accountNumber = $bankAccounts[$selectedBank] . rand(100, 999);
                    $teacherName = $teacher->name;
                    
                    // Set payment data
                    $paymentData = [
                        'harga' => $jenis->harga,
                        'payment_method' => 'transfer',
                        'payment_account' => "$selectedBank $accountNumber a.n. $teacherName",
                        'payment_instructions' => 
                            "INSTRUKSI PEMBAYARAN:\n" .
                            "1. Transfer ke rekening: $selectedBank $accountNumber\n" .
                            "2. Atas nama: $teacherName\n" .
                            "3. Jumlah: Rp " . number_format($jenis->harga, 0, ',', '.') . "\n" .
                            "4. Upload bukti transfer maksimal 3 hari setelah pendaftaran\n" .
                            "5. Verifikasi oleh admin/teacher dalam 1x24 jam\n" .
                            "6. Hubungi 0812-3456-7890 jika ada masalah"
                    ];
                    
                    // Update kelas
                    $kelasItem->update($paymentData);
                }
            }
        }
        
        $this->command->info('Payment info updated for all classes!');
        $this->command->info('Total classes updated: ' . Kelas::count());
    }
}