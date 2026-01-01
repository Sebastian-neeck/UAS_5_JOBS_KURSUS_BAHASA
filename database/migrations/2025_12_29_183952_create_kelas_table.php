<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_kursus_id')->constrained('jenis_kursus')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_kelas');
            $table->string('kode_kelas')->unique();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->time('jadwal');  // ⬅️ PERUBAHAN 1: dari 'waktu_kelas' ke 'jadwal'
            $table->integer('kapasitas');  // ⬅️ PERUBAHAN 2: dari 'kuota' ke 'kapasitas'
            $table->integer('terisi')->default(0);
            $table->string('status')->default('draft');  // ⬅️ PERUBAHAN 3: dari ENUM ke string
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};