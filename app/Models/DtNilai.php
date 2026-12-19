<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DtNilai extends Model
{
    protected $table = 'dt_nilai';
    protected $primaryKey = 'ID_DT_NILAI';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_SISWA_KELAS',
        'KODE_MAPEL',
        'JENIS_NILAI',
        'NILAI_KOMPONEN',
    ];

    protected $casts = [
        'NILAI_KOMPONEN' => 'float',
    ];

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function siswaKelas()
    {
        return $this->belongsTo(SiswaKelas::class, 'ID_SISWA_KELAS', 'ID_SISWA_KELAS');
    }

    public function hitungStatusKetuntasan(float $kkm = 75): string
    {
        $nilai = (float) $this->NILAI_KOMPONEN;

        if ($nilai <= 40) {
            return 'Belum mencapai';
        }

        if ($nilai <= 65) {
            return 'Belum tuntas';
        }

        if ($nilai <= 85) {
            return 'Tuntas';
        }

        return 'Pengayaan';
    }
}
