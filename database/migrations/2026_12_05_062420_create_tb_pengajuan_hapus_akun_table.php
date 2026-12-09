<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengajuan_hapus_akun', function (Blueprint $table) {
            $table->id('id_pengajuan');

            // Siswa yang mengajukan penghapusan akun
            $table->unsignedBigInteger('id_siswa')->unique();

            // Alasan pengajuan dari siswa
            $table->text('alasan');

            // Status pengajuan
            $table->enum('status_pengajuan', [
                'pending',
                'disetujui',
                'ditolak'
            ])->default('pending');

            // Admin yang memproses pengajuan
            $table->unsignedBigInteger('id_admin')->nullable();

            // Catatan atau alasan keputusan admin
            $table->text('catatan_admin')->nullable();

            // Waktu pengajuan dan pemrosesan
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->timestamp('tanggal_diproses')->nullable();

            // Relasi ke tabel siswa
            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('tb_siswa')
                ->onDelete('cascade');

            // Relasi ke tabel admin
            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('tb_admin')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengajuan_hapus_akun');
    }
};
