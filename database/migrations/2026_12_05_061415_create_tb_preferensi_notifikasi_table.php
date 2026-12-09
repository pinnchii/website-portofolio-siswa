<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_preferensi_notifikasi', function (Blueprint $table) {
            $table->id('id_preferensi');

            $table->unsignedBigInteger('id_siswa')->unique();

            $table->boolean('komentar_karya')->default(true);
            $table->boolean('apresiasi_karya')->default(true);
            $table->boolean('status_publikasi')->default(true);
            $table->boolean('informasi_revisi')->default(true);

            $table->timestamps();

            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('tb_siswa')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_preferensi_notifikasi');
    }
};