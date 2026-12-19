<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class MstKurikulum extends Model
{
    use HasFactory;

    protected $table = 'mst_kurikulum';
    protected $primaryKey = 'ID_KURIKULUM';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'ID_KURIKULUM',
        'NAMA_KURIKULUM',
        'NO_SK_PENETAPAN',
        'STATUS_KURIKULUM',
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

    public function mataPelajaran()
    {
        return $this->hasMany(MstMapel::class, 'ID_KURIKULUM', 'ID_KURIKULUM');
    }
}
