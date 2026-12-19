<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MstSiswa;
use App\Models\Karyawan;
use App\Models\MitraPkl;
use App\Models\PendaftaranPKL;

class PklSiswa extends Model
{
    protected $table = 'pkl_siswa'; 
    protected $primaryKey = 'ID_PKL_SISWA'; 

    public $timestamps = false;

    protected $fillable = [
        'ID_SISWA_TETAP',
        'ID_MITRA_PKL',
        'NIP_KARYAWAN',
        'KODE_TA',
        'STATUS_PKL_SISWA',
        'TGL_MULAI_PKL_SISWA',
        'TGL_SELESAI_PKL_SISWA',
        'NILAI_PKL',
        'JUDUL_LAPORAN_PKL',
        'LINK_LAPORAN_PKL',
        'LINK_GAMBAR_MAP',
        'JARAK_KE_MITRA',
    ];

    public function siswa()
    {
        return $this->belongsTo(MstSiswa::class, 'ID_SISWA_TETAP', 'ID_SISWA_TETAP');
    }

    public function pembimbing()
    {
        return $this->belongsTo(Karyawan::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function mitra()
    {
        return $this->belongsTo(MitraPkl::class, 'ID_MITRA_PKL', 'ID_MITRA_PKL');
    }

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranPKL::class, 'ID_PENDAF_PKL', 'ID_PENDAF_PKL');
    }

    public function getSTATUSPKLAttribute()
    {
        return $this->attributes['STATUS_PKL_SISWA'] ?? null;
    }

    public function setSTATUSPKLAttribute($value): void
    {
        $this->attributes['STATUS_PKL_SISWA'] = $value;
    }

    public function toArray()
    {
        $data = parent::toArray();
        $data['STATUS_PKL'] = $data['STATUS_PKL'] ?? ($data['STATUS_PKL_SISWA'] ?? null);

        return $data;
    }
}
