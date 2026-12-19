<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaKelas extends Model
{
    protected $table = 'siswa_kelas';
    protected $primaryKey = 'ID_SISWA_KELAS';
    public $timestamps = false;

    protected $fillable = [
        'ID_SISWA_KELAS',
        'ID_SISWA_TETAP',
        'ID_KELAS',
        'KODE_TA',
    ];

    public function siswa()
    {
        return $this->belongsTo(MstSiswa::class, 'ID_SISWA_TETAP', 'ID_SISWA_TETAP');
    }

    public function kelas()
    {
        return $this->belongsTo(MstKelas::class, 'ID_KELAS', 'ID_KELAS');
    }

    public function nilai()
    {
        return $this->hasMany(DtNilai::class, 'ID_SISWA_KELAS', 'ID_SISWA_KELAS');
    }

    public function rapor()
    {
        return $this->hasMany(TrRapor::class, 'ID_SISWA_KELAS', 'ID_SISWA_KELAS');
    }
}
