<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah nilai baru ke ENUM
        DB::statement("ALTER TABLE pendaftaran 
            MODIFY COLUMN status_pembayaran 
            ENUM('pending', 'menunggu_verifikasi', 'lunas', 'ditolak', 'gagal', 'expired') 
            DEFAULT 'pending'");
        
        // Optional: Update catatan di database
        DB::table('pendaftaran')
            ->where('bukti_transfer', '!=', null)
            ->where('status_pembayaran', 'pending')
            ->update([
                'status_pembayaran' => 'menunggu_verifikasi',
                'catatan' => DB::raw("COALESCE(CONCAT(catatan, ' - Bukti sudah diupload'), 'Bukti sudah diupload')")
            ]);
    }

    public function down(): void
    {
        // Kembalikan ke ENUM lama
        DB::statement("ALTER TABLE pendaftaran 
            MODIFY COLUMN status_pembayaran 
            ENUM('pending', 'lunas', 'gagal') 
            DEFAULT 'pending'");
    }
};