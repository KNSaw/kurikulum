<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KonsentrasiKeahlian extends Model
{
    protected $table = 'ref_konsentrasi_keahlian';
    protected $primaryKey = 'ID_KONSENTRASI_KEAHLIAN';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'ID_KONSENTRASI_KEAHLIAN',
        'ID_PROG_KEAHLIAN',
        'NAMA_KONSENTRASI_KEAHLIAN',
        'IS_DELETE',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function (Builder $query) {
            $query->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0);
        });
    }

    public function delete()
    {
        $this->IS_DELETE = 1;

        return $this->save();
    }

    public function programKeahlian()
    {
        return $this->belongsTo(ProgramKeahlian::class, 'ID_PROG_KEAHLIAN', 'ID_PROG_KEAHLIAN');
    }

    public function programAktif()
    {
        return $this->programKeahlian()->where(function ($query) {
            $query->whereNull('IS_DELETE')->orWhere('IS_DELETE', 0);
        });
    }
}
