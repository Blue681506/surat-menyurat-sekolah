
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disposisi', function (Blueprint $table) {
            $table->id('id_disp');

            $table->foreignId('id_surat_m')
                  ->constrained('surat_masuk', 'id_surat_m')
                  ->cascadeOnDelete();

            $table->foreignId('id_pengirim')
                  ->constrained('users', 'id_user');

            $table->foreignId('id_penerima')
                  ->constrained('users', 'id_user');

            $table->text('isi_disposisi');
            $table->date('tgl_disposisi');
            $table->date('batas_tindak_lanjut')->nullable();

            $table->enum('status_tindak_lanjut', [
                'belum',
                'proses',
                'selesai'
            ])->default('belum');

            $table->text('catatan_tindak_lanjut')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disposisi');
    }
};
