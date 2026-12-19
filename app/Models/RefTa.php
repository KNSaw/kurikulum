<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefTa extends Model
{
    protected $table = 'ref_ta';
    protected $primaryKey = 'KODE_TA';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'KODE_TA',
        'TA',
        'SEMESTER',
        'IS_CURRENT',
    ];
}
