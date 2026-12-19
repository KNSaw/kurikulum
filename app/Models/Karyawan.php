<?php

namespace App\Models;

use App\Models\Concerns\HasApiRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Karyawan extends Authenticatable
{
    use HasApiTokens;
    use HasApiRoles;

    protected $table = 'mst_karyawan';
    protected $primaryKey = 'NIP_KARYAWAN';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'NIP_KARYAWAN',
        'ID_UNIT',
        'NAMA_KARYAWAN',
        'NAMA_LENGKAP_GELAR',
        'GOLONGAN_KARYAWAN',
        'JABATAN_FUNGSIONAL',
        'TANGGAL_MASUK',
        'STATUS_KEPEGAWAIAN',
        'NIK_KARYAWAN',
        'TEMPAT_LAHIR_KARYAWAN',
        'GENDER_KARYAWAN',
        'TGL_LAHIR_KARYAWAN',
        'ALAMAT_KARYAWAN',
        'NO_HP_KARYAWAN',
        'EMAIL_KARYAWAN',
        'PASSWORD_KARYAWAN',
        'PEND_TERAKHIR_KARYAWAN',
        'PRODI_KARYAWAN',
        'SERTIFIKAT_PENDIDIK',
        'LINK_FOTO_KARYAWAN',
        'IS_DELETE'
    ];

    protected $hidden = [
        'PASSWORD_KARYAWAN',
    ];

    public function getAuthPassword()
    {
        return $this->PASSWORD_KARYAWAN;
    }

    public function getAuthIdentifier()
    {
        return $this->NIP_KARYAWAN;
    }

    public function getRoleAttribute()
    {
        return $this->JABATAN_FUNGSIONAL;
    }

    public function guruMapel()
    {
        return $this->hasMany(GuruMapel::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function mapel()
    {
        return $this->belongsToMany(
            MstMapel::class,
            'guru_mapel',
            'NIP_KARYAWAN',
            'KODE_MAPEL',
            'NIP_KARYAWAN',
            'KODE_MAPEL'
        );
    }

    public function pklSiswa()
    {
        return $this->hasMany(PklSiswa::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function jadwal()
    {
        return $this->hasMany(TrJadwal::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }
}