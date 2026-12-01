<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $primaryKey = 'id_surat_k';

    protected $fillable = [
        'no_surat',
        'tujuan',
        'perihal',
        'tgl_surat',
        'file_surat',
        'status',
        'catatan_revisi',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tgl_surat' => 'date',
        ];
    }

    // Pengguna yang membuat surat keluar
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }
}
