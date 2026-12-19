<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstKelas extends Model
{
    protected $table = 'mst_kelas';
    protected $primaryKey = 'ID_KELAS';
    public $timestamps = false;

    protected $fillable = [
        'ID_TINGKAT',
        'KODE_KELAS',
        'IS_DELETE',
        'KUOTA_KELAS'
    ];

    public function siswa()
    {
        return $this->belongsToMany(MstSiswa::class, 'siswa_kelas', 'ID_KELAS', 'ID_SISWA_TETAP');
    }

    public function lessonPlans()
    {
        return $this->hasMany(TrLessonPlan::class, 'ID_KELAS', 'ID_KELAS');
    }
}
