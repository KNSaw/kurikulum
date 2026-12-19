<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstTujuanPembelajaran extends Model
{
    protected $table = 'mst_tujuan_pembelajaran';
    protected $primaryKey = 'ID_TUJUAN_PEMB';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_TUJUAN_PEMB',
        'ID_CAP_PEMB',
        'DESKRIPSI_TUJUAN_PEMB',
        'IS_DELETE',
    ];

    public function capaianPembelajaran()
    {
        return $this->belongsTo(MstCapaianPembelajaran::class, 'ID_CAP_PEMB', 'ID_CAP_PEMB');
    }

    public function arahTujuanPembelajaran()
    {
        return $this->hasMany(MstArahTujuanPembelajaran::class, 'ID_TUJUAN_PEMB', 'ID_TUJUAN_PEMB')
            ->where('IS_DELETE', '!=', 1);
    }
}
