<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstProtaProsem extends Model
{
    protected $table      = 'mst_prota_prosem';
    protected $primaryKey = 'ID_PROTA_PROSEM';
    public    $timestamps = false;

    protected $fillable = [
        'ID_PROTA_PROSEM',
        'ID_ATP',
        'KODE_MAPEL',
        'POKOK_MATERI',
        'ALOKASI_JP',
        'ALOKASI_TA',
        'ALOKASI_SEMESTER',
        'ALOKASI_BULAN',
        'ALOKASI_MINGGU',
        'NIP_VALIDATOR_PROTA_PROSEM',
        'IS_DELETE',
    ];

    protected $casts = [
        'ALOKASI_JP'     => 'float',
        'ALOKASI_MINGGU' => 'integer',
        'IS_DELETE'      => 'integer',
    ];

    public function atp()
    {
        return $this->belongsTo(MstArahTujuanPembelajaran::class, 'ID_ATP', 'ID_ATP');
    }

    public function mapel()
    {
        return $this->belongsTo(MstMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    /**
     * Relasi ke TahunAjaran (ref_ta)
     * JOIN: ALOKASI_TA (varchar) dengan KODE_TA (int)
     */
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'ALOKASI_TA', 'KODE_TA');
    }
}