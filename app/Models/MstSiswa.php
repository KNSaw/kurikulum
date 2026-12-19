<?php

namespace App\Models;

use App\Models\Concerns\HasApiRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class MstSiswa extends Authenticatable
{
    use HasApiTokens;
    use HasApiRoles;

    protected $table = 'mst_siswa';
    public $incrementing = false;
    protected $keyType = 'int';

    // primary key tabel master siswa
    protected $primaryKey = 'ID_SISWA_TETAP';
    public $timestamps = false;

    protected $fillable = [
        'ID_SISWA_TETAP',
        'ID_PENDAFTARAN',
        'KODE_TA',
        'KODE_CALON_SISWA',
        'NISN_SISWA',
        'NAMA_SISWA_TETAP',
        'TGL_LAHIR_SISWA',
        'TEMPAT_LAHIR_SISWA',
        'GENDER_SISWA',
        'GOLDAR_SISWA',
        'NO_HP_SISWA',
        'ALAMAT_JALAN_SISWA',
        'RT_SISWA',
        'RW_SISWA',
        'KELURAHAN_SISWA',
        'KECAMATAN_SISWA',
        'KOTA_KAB_SISWA',
        'PROVINSI_SISWA',
        'KODE_POS_SISWA',
        'NIK_SISWA',
        'NAMA_ORTU_SISWA',
        'NIK_ORTU_SISWA',
        'PERAN_ORTU_SISWA',
        'TAHUN_LULUS',
        'PASSWORD_SISWA',
        'IS_DELETE',
    ];

    protected $hidden = [
        'PASSWORD_SISWA',
    ];

    public function getAuthPassword()
    {
        return $this->PASSWORD_SISWA;
    }

    public function kelas()
    {
        return $this->belongsToMany(MstKelas::class, 'siswa_kelas', 'ID_SISWA_TETAP', 'ID_KELAS');
    }
}
