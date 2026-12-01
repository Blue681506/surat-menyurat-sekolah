<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $primaryKey = 'id_surat_m';

    protected $fillable = [
        'no_surat',
        'tgl_terima',
        'pengirim',
        'perihal',
        'file_surat',
        'keterangan',
        'created_by',
    ];

    protected $casts = [
        'tgl_terima' => 'date',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function disposisi(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'id_surat_m', 'id_surat_m');
    }
}
