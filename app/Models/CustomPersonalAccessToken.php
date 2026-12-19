<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class CustomPersonalAccessToken extends SanctumPersonalAccessToken
{
    /**
     * Tetap gunakan tabel bawaan Sanctum.
     */
    protected $table = 'personal_access_tokens';

    /**
     * Override agar tokenable_id disimpan & dibaca sebagai string,
     * sehingga NIP_KARYAWAN (varchar) bisa digunakan sebagai tokenable_id.
     */
    protected $casts = [
        'abilities'    => 'json',
        'last_used_at' => 'datetime',
        'expires_at'   => 'datetime',
        'tokenable_id' => 'string', // ← ini kuncinya
    ];

    /**
     * Find token dan resolve tokenable-nya menggunakan string ID.
     */
    public static function findToken($token)
    {
        if (!str_contains($token, '|')) {
            return static::where('token', hash('sha256', $token))->first();
        }

        [$id, $token] = explode('|', $token, 2);

        $instance = static::find($id);

        if ($instance) {
            return hash_equals($instance->token, hash('sha256', $token)) ? $instance : null;
        }

        return null;
    }

    /**
     * Resolve tokenable (Karyawan/MstSiswa) menggunakan string tokenable_id.
     */
    public function tokenable()
    {
        return $this->morphTo('tokenable', 'tokenable_type', 'tokenable_id');
    }
}