<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kembalikan ke enum yang sesuai dengan seeder
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['pending', 'lunas', 'gagal'])->default('pending')->change();
        });
        
        // Tambah field bukti_transfer
        Schema::table('pendaftaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pendaftaran', 'bukti_transfer')) {
                $table->string('bukti_transfer')->nullable()->after('metode_pembayaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->enum('status_pembayaran', ['pending', 'menunggu_bukti', 'menunggu_verifikasi', 'lunas', 'ditolak', 'expired'])->default('pending')->change();
        });
    }
};