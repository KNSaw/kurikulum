<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstCapaianPembelajaran extends Model
{
    protected $table = 'mst_capaian_pembelajaran';
    protected $primaryKey = 'ID_CAP_PEMB';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'ID_CAP_PEMB',
        'DESKRIPSI_CAP_PEMB',
        'ELEMEN_CAP_PEMB',
        'IS_DELETE',
    ];

    public function tujuanPembelajaran()
    {
        return $this->hasMany(MstTujuanPembelajaran::class, 'ID_CAP_PEMB', 'ID_CAP_PEMB');
    }
}
