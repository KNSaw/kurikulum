<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlottingGuru extends Model
{
    protected $table = 'guru_mapel';
    protected $primaryKey = 'ID_GURU_MAPEL';
    protected $fillable = ['NIP_KARYAWAN', 'KODE_MAPEL'];
    public $timestamps = false;
    public $incrementing = false; // Karena ID tidak auto_increment
    protected $keyType = 'int';

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }
}