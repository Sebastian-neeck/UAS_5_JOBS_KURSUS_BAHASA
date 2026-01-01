<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // HANYA tambah kolom di pendaftaran (untuk tracking progress)
        Schema::table('pendaftaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pendaftaran', 'status_kelulusan')) {
                $table->string('status_kelulusan')->default('proses')->after('metode_pembayaran');
            }
            
            if (!Schema::hasColumn('pendaftaran', 'nilai_akhir')) {
                $table->decimal('nilai_akhir', 5, 2)->nullable()->after('status_kelulusan');
            }
            
            if (!Schema::hasColumn('pendaftaran', 'persentase_kehadiran')) {
                $table->integer('persentase_kehadiran')->default(0)->after('nilai_akhir');
            }
            
            if (!Schema::hasColumn('pendaftaran', 'sertifikat_url')) {
                $table->string('sertifikat_url')->nullable()->after('persentase_kehadiran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $columns = ['status_kelulusan', 'nilai_akhir', 'persentase_kehadiran', 'sertifikat_url'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('pendaftaran', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};