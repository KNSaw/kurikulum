<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraPkl extends Model
{
    protected $table = 'mitra_pkl';
    protected $primaryKey = 'ID_MITRA_PKL';
    public $timestamps = false;

    protected $fillable = [
        'NAMA_MITRA_PKL',
        'STATUS_MITRA_PKL',
        'ALAMAT_MITRA_PKL',
        'NO_TELP_MITRA_PKL',
        'JARAK_TEMPAT_PKL',
        'NO_MOU_PKL'
    ];

    public function pklSiswa()
    {
        return $this->hasMany(PklSiswa::class, 'ID_MITRA_PKL', 'ID_MITRA_PKL');
    }
}
