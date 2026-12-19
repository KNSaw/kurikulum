<?php

namespace App\Exports;

use App\Models\Karyawan;
use App\Models\MstKriteriaKetuntasan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;

class KktpExport implements FromCollection, WithHeadings, WithTitle, WithMapping
{
    public function __construct(
        private readonly ?string $search = null,
        private readonly ?int $idAtp = null,
        private readonly ?Karyawan $user = null,
    ) {
    }

    public function collection()
    {
        $query = MstKriteriaKetuntasan::with(['atp.guruMapel.mapel'])
            ->active();

        if ($this->user) {
            $query->whereHas('atp.guruMapel', function ($q) {
                $q->where('NIP_KARYAWAN', $this->user->NIP_KARYAWAN);
            });
        }

        if ($this->idAtp !== null) {
            $query->where('ID_ATP', $this->idAtp);
        }

        if ($this->search !== null && trim($this->search) !== '') {
            $keyword = $this->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('ID_ATP', $keyword)
                    ->orWhere('INTERVAL_NILAI', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('DESKRIPSI_INTERVAL', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('atp', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_ATP', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orWhereHas('atp.guruMapel.mapel', function ($sub) use ($keyword) {
                        $sub->where('NAMA_MAPEL', 'LIKE', '%' . $keyword . '%');
                    });
            });
        }

        return $query->orderBy('INTERVAL_NILAI', 'asc')->get();
    }

    public function map($kktp): array
    {
        return [
            $kktp->ID_KKTP,
            $kktp->ID_ATP,
            optional(optional($kktp->atp)->guruMapel)->KODE_MAPEL,
            optional(optional(optional($kktp->atp)->guruMapel)->mapel)->NAMA_MAPEL,
            $kktp->INTERVAL_NILAI,
            $kktp->DESKRIPSI_INTERVAL,
        ];
    }

    public function headings(): array
    {
        return [
            'ID KKTP',
            'ID ATP',
            'Kode Mapel',
            'Nama Mapel',
            'Interval Nilai',
            'Deskripsi Interval',
        ];
    }

    public function title(): string
    {
        return 'Data KKTP';
    }
}
