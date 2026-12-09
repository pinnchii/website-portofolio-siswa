
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_favorit', function (Blueprint $table) {
            $table->id('id_favorit');

            // Tipe integer harus sama dengan tabel referensi
            $table->unsignedBigInteger('id_siswa');
$table->unsignedBigInteger('id_proyek');

            $table->timestamp('created_at')->useCurrent();

            $table->unique(['id_siswa', 'id_proyek']);

            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('tb_siswa')
                ->cascadeOnDelete();

            $table->foreign('id_proyek')
                ->references('id_proyek')
                ->on('tb_proyek')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_favorit');
    }
};
