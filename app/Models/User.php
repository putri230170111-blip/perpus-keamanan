<?php

namespace App\Models;

use App\Services\AesGcmService;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model pengguna aplikasi (peran admin atau anggota).
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Kolom yang dapat diisi secara massal. Kolom role sengaja dikecualikan.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'telepon_enc',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Daftar peminjaman milik pengguna ini.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Periksa apakah pengguna memiliki peran admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Dekripsi nomor telepon hanya saat dipanggil secara eksplisit.
     */
    public function teleponTerdekripsi(): string
    {
        return app(AesGcmService::class)->decrypt($this->telepon_enc);
    }
}
