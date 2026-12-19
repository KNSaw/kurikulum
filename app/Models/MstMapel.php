<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MstMapel extends Model
{
    use HasFactory;

    protected $table = 'mst_mapel';
    protected $primaryKey = 'KODE_MAPEL';
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'KODE_MAPEL',
        'ID_KURIKULUM',
        'ID_PROG_KEAHLIAN',
        'ID_KONSENTRASI_KEAHLIAN',
        'KATEGORI_KEJURUAN',
        'NAMA_MAPEL',
        'JP',
        'TOTAL_JP',
        'FASE',
        'SEMESTER_MAPEL',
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

    public function programKeahlian()
    {
        return $this->belongsTo(ProgramKeahlian::class, 'ID_PROG_KEAHLIAN', 'ID_PROG_KEAHLIAN');
    }

    public function konsentrasiKeahlian()
    {
        return $this->belongsTo(KonsentrasiKeahlian::class, 'ID_KONSENTRASI_KEAHLIAN', 'ID_KONSENTRASI_KEAHLIAN');
    }

    public function guruMapel()
    {
        return $this->hasMany(GuruMapel::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function guru()
    {
        return $this->belongsToMany(
            Karyawan::class,
            'guru_mapel',
            'KODE_MAPEL',
            'NIP_KARYAWAN',
            'KODE_MAPEL',
            'NIP_KARYAWAN'
        );
    }

    public function nilai()
    {
        return $this->hasMany(DtNilai::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }

    public function lessonPlans()
    {
        return $this->hasMany(TrLessonPlan::class, 'KODE_MAPEL', 'KODE_MAPEL');
    }
}
