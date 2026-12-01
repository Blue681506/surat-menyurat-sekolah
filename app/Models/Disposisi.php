<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disposisi extends Model
{
    protected $table = 'disposisi';

    protected $primaryKey = 'id_disp';

    protected $fillable = [
        'id_surat_m',
        'id_pengirim',
        'id_penerima',
        'isi_disposisi',
        'tgl_disposisi',
        'batas_tindak_lanjut',
        'status_tindak_lanjut',
        'catatan_tindak_lanjut',
    ];

    protected function casts(): array
    {
        return [
            'tgl_disposisi' => 'date',
            'batas_tindak_lanjut' => 'date',
        ];
    }

    // Surat masuk yang diberi disposisi
    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(
            SuratMasuk::class,
            'id_surat_m',
            'id_surat_m'
        );
    }

    // Pengguna yang mengirim disposisi
    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengirim', 'id_user');
    }

    // Pengguna yang menerima disposisi
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_penerima', 'id_user');
    }
}
