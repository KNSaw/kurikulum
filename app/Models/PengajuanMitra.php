<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MstSiswa;

class PengajuanMitra extends Model
{
    protected $table = 'pengajuan_mitra';
    protected $primaryKey = 'ID_PENGAJUAN';
    public $timestamps = true;

    // Status constants
    const STATUS_PENGAJUAN   = 'Pengajuan';
    const STATUS_AKTIF       = 'Aktif';
    const STATUS_TIDAK_RELEVAN = 'Tidak Relevan';

    protected $fillable = [
        'ID_SISWA',
        'ID_MITRA_PKL',
        'ID_PENDAF_PKL',
        'STATUS_PENGAJUAN',
        'CATATAN',
    ];

    public function siswa()
    {
        return $this->belongsTo(MstSiswa::class, 'ID_SISWA', 'ID_SISWA_TETAP');
    }

    public function mitraPkl()
    {
        return $this->belongsTo(MitraPkl::class, 'ID_MITRA_PKL', 'ID_MITRA_PKL');
    }

    public function pendaftaranPkl()
    {
        return $this->belongsTo(PendaftaranPKL::class, 'ID_PENDAF_PKL', 'ID_PENDAF_PKL');
    }

    public function scopeStatusPengajuan($query)
    {
        return $query->where('STATUS_PENGAJUAN', self::STATUS_PENGAJUAN);
    }

    public function scopeStatusAktif($query)
    {
        return $query->where('STATUS_PENGAJUAN', self::STATUS_AKTIF);
    }

    public function scopeTidakRelevan($query)
    {
        return $query->where('STATUS_PENGAJUAN', self::STATUS_TIDAK_RELEVAN);
    }
}
