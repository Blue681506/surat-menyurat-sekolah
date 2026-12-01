
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluar', function (Blueprint $table) {
            $table->id('id_surat_k');
            $table->string('no_surat')->nullable();
            $table->string('tujuan');
            $table->string('perihal');
            $table->date('tgl_surat');
            $table->string('file_surat');

            $table->enum('status', [
                'draft',
                'diajukan',
                'revisi',
                'disetujui',
                'dikirim',
                'arsip'
            ])->default('draft');

            $table->text('catatan_revisi')->nullable();

            $table->foreignId('created_by')
                  ->constrained('users', 'id_user');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
    }
};
