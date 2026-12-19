<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrNotifikasi extends Model
{
    protected $table = 'tr_notifikasi';
    protected $primaryKey = 'ID_NOTIFIKASI';
    
    public $timestamps = false; 

    protected $fillable = [
        'NIP_PENERIMA',
        'JUDUL_NOTIF',
        'PESAN_NOTIF',
        'IS_READ',
        'TGL_NOTIF'
    ];
}
