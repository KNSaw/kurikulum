<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrLessonPlan extends Model
{
    protected $table = 'tr_lesson_plan';
    protected $primaryKey = 'ID_LESSON_PLAN';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_ATP',
        'KODE_MAPEL',
        'ID_KELAS',
        'TGL_MULAI_LESSON_PLAN',
        'TGL_SELESAI_LESSON_PLAN',
        'MATERI_PELAJARAN',
        'STATUS_LESSON_PLAN',
        'NIP_VALIDATOR_LESSON_PLAN',
    ];

    public function atp()
    {
        return $this->belongsTo(MstArahTujuanPembelajaran::class, 'ID_ATP', 'ID_ATP');
    }

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function kelas()
    {
        return $this->belongsTo(MstKelas::class, 'ID_KELAS', 'ID_KELAS');
    }

    public function validator()
    {
        return $this->belongsTo(Karyawan::class, 'NIP_VALIDATOR_LESSON_PLAN', 'NIP_KARYAWAN');
    }
}
