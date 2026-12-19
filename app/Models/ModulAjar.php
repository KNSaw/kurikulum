<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModulAjar extends Model
{
    protected $table = 'modul_ajar';   

    protected $primaryKey = 'ID_MODUL_AJAR'; 
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_MODUL_AJAR',
        'ID_KKTP',
        'KEGIATAN_AWAL',
        'KEGIATAN_INTI',
        'KEGIATAN_PENUTUP',
        'LAMPIRAN_MODUL'
    ];

    public function kriteriaKetuntasan()
    {
        return $this->belongsTo(MstKriteriaKetuntasan::class, 'ID_KKTP', 'ID_KKTP');
    }
}
