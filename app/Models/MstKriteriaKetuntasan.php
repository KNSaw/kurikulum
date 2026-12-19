<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstKriteriaKetuntasan extends Model
{
    protected $table = 'mst_kriteria_ketuntasan';

    protected $primaryKey = 'ID_KKTP';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_KKTP',
        'ID_ATP',
        'ID_MODUL_AJAR',
        'INTERVAL_NILAI',
        'DESKRIPSI_INTERVAL',
        'IS_DELETE',
    ];

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->where('IS_DELETE', 0)->orWhereNull('IS_DELETE');
        });
    }

    public function atp()
    {
        return $this->belongsTo(MstArahTujuanPembelajaran::class, 'ID_ATP', 'ID_ATP');
    }

    public function modulAjar()
    {
        return $this->belongsTo(ModulAjar::class, 'ID_MODUL_AJAR', 'ID_MODUL_AJAR');
    }
}
