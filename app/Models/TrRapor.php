<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrRapor extends Model
{
    protected $table = 'tr_rapor';
    protected $primaryKey = 'ID_TR_RAPOR';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_SISWA_KELAS',
        'KODE_MAPEL',
        'NILAI_AKHIR_MAPEL',
    ];

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function siswaKelas()
    {
        return $this->belongsTo(SiswaKelas::class, 'ID_SISWA_KELAS', 'ID_SISWA_KELAS');
    }
}
