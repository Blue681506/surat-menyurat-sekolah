<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi surat masuk yang dibuat pengguna
    public function suratMasukDibuat(): HasMany
    {
        return $this->hasMany(SuratMasuk::class, 'created_by', 'id_user');
    }

    // Relasi surat keluar yang dibuat pengguna
    public function suratKeluarDibuat(): HasMany
    {
        return $this->hasMany(SuratKeluar::class, 'created_by', 'id_user');
    }

    // Relasi disposisi yang dikirim
    public function disposisiDikirim(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'id_pengirim', 'id_user');
    }

    // Relasi disposisi yang diterima
    public function disposisiDiterima(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'id_penerima', 'id_user');
    }
}
