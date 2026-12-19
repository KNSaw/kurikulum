<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'ref_ta';
    protected $primaryKey = 'KODE_TA';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'KODE_TA',
        'TA',
        'SEMESTER',
        'IS_CURRENT',
    ];
}
