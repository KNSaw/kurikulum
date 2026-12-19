<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstArahTujuanPembelajaran extends Model
{
    protected $table = 'mst_arah_tujuan_pembelajaran';
    protected $primaryKey = 'ID_ATP';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_ATP',
        'ID_TUJUAN_PEMB',
        'ID_GURU_MAPEL',
        'DESKRIPSI_ATP',
        'IS_DELETE',
    ];

    public function tujuanPembelajaran()
    {
        return $this->belongsTo(MstTujuanPembelajaran::class, 'ID_TUJUAN_PEMB', 'ID_TUJUAN_PEMB');
    }

    public function guruMapel()
    {
        return $this->belongsTo(GuruMapel::class, 'ID_GURU_MAPEL', 'ID_GURU_MAPEL');
    }

    public function lessonPlans()
    {
        return $this->hasMany(TrLessonPlan::class, 'ID_ATP', 'ID_ATP');
    }
}
