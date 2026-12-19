<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPKL extends Model
{
    protected $table = 'pendaf_pkl';
    protected $primaryKey = 'ID_PENDAF_PKL';
    public $timestamps = false;

    protected $fillable = [
        'ID_PENDAF_PKL',
        'KODE_TA',
        'TGL_MULAI_PKL',
        'TGL_SELESAI_PKL',
        'STATUS_PKL'
    ];

    public function pklSiswa()
    {
        return $this->hasMany(PklSiswa::class, 'ID_PENDAF_PKL', 'ID_PENDAF_PKL');
    }
}