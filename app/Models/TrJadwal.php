<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Karyawan;

class TrJadwal extends Model
{
    protected $table = 'tr_jadwal';
    protected $primaryKey = 'ID_TR_JADWAL';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ID_TR_JADWAL',
        'NIP_KARYAWAN',
        'KODE_MAPEL',
        'ID_KELAS',
        'HARI_JADWAL',
        'TGL_JADWAL',
        'RUANGAN_MAPEL',
        'JAM_MULAI_MAPEL',
        'JAM_SELESAI_MAPEL',
        'STATUS_PRESENSI_GURU',
    ];

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function presensiSiswa()
    {
        return $this->hasMany(PresensiSiswa::class, 'ID_TR_JADWAL', 'ID_TR_JADWAL');
    }

    public function guru()
    {
        return $this->belongsTo(Karyawan::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function kelas()
    {
        return $this->belongsTo(MstKelas::class, 'ID_KELAS', 'ID_KELAS');
    }

    public static function getByGuru(string $nip)
    {
        return self::where('NIP_KARYAWAN', $nip)
            ->with(['guru', 'mapel'])
            ->orderBy('HARI_JADWAL')
            ->orderBy('JAM_MULAI_MAPEL')
            ->get();
    }

    public static function getByKelas(int $kelasId)
    {
        return self::where('ID_KELAS', $kelasId)
            ->with(['guru', 'mapel'])
            ->orderBy('HARI_JADWAL')
            ->orderBy('JAM_MULAI_MAPEL')
            ->get();
    }
}
