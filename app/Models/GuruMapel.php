<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruMapel extends Model
{
    protected $table = 'guru_mapel';
    protected $primaryKey = 'ID_GURU_MAPEL';
    protected $fillable = ['NIP_KARYAWAN', 'KODE_MAPEL'];
    public $timestamps = false;
    public $incrementing = true;
    protected $keyType = 'int';

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function guru()
    {
        return $this->belongsTo(Karyawan::class, 'NIP_KARYAWAN', 'NIP_KARYAWAN');
    }

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }
}
