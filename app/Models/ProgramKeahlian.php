<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProgramKeahlian extends Model
{
    protected $table = 'ref_program_keahlian';
    protected $primaryKey = 'ID_PROG_KEAHLIAN';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'ID_PROG_KEAHLIAN',
        'ID_KURIKULUM',
        'NAMA_PROG_KEAHLIAN',
        'IS_DELETE',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('not_deleted', function (Builder $query) {
            $query->where(function (Builder $innerQuery) {
                $innerQuery->whereNull('IS_DELETE')
                    ->orWhere('IS_DELETE', 0);
            });
        });
    }

    public function delete()
    {
        $this->IS_DELETE = 1;

        return $this->save();
    }

    public function konsentrasiKeahlian()
    {
        return $this->hasMany(KonsentrasiKeahlian::class, 'ID_PROG_KEAHLIAN', 'ID_PROG_KEAHLIAN');
    }

    public function kurikulum()
    {
        return $this->belongsTo(MstKurikulum::class, 'ID_KURIKULUM', 'ID_KURIKULUM');
    }
}
