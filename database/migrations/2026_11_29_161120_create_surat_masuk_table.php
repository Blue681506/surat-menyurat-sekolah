
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id('id_surat_m');
            $table->string('no_surat');
            $table->date('tgl_terima');
            $table->string('pengirim');
            $table->string('perihal');
            $table->string('file_surat');
            $table->text('keterangan')->nullable();

            $table->foreignId('created_by')
                  ->constrained('users', 'id_user');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_masuk');
    }
};
