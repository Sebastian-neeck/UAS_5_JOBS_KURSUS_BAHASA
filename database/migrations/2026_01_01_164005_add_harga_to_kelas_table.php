<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah field di tabel kelas
        Schema::table('kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('kelas', 'harga')) {
                $table->decimal('harga', 12, 2)->default(0)->after('kode_kelas');
            }
            if (!Schema::hasColumn('kelas', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('harga');
            }
            if (!Schema::hasColumn('kelas', 'payment_account')) {
                $table->text('payment_account')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('kelas', 'payment_instructions')) {
                $table->text('payment_instructions')->nullable()->after('payment_account');
            }
        });

        // Tambah field di tabel pendaftaran - URUTAN DIPERBAIKI
        Schema::table('pendaftaran', function (Blueprint $table) {
            if (!Schema::hasColumn('pendaftaran', 'bukti_transfer')) {
                $table->string('bukti_transfer')->nullable()->after('sertifikat_url');
            }
            if (!Schema::hasColumn('pendaftaran', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('bukti_transfer');
            }
            if (!Schema::hasColumn('pendaftaran', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->constrained('users')->after('verified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn(['harga', 'payment_method', 'payment_account', 'payment_instructions']);
        });

        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn(['bukti_transfer', 'verified_at', 'verified_by']);
        });
    }
};