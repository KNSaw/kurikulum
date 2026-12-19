<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $table = 'access_log';
    protected $primaryKey = 'ID_ACCESS_LOG';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'ID_ACCESS_LOG',
        'USERNAME',
        'ROLE',
        'START_LOGIN',
        'END_LOGIN',
    ];
}