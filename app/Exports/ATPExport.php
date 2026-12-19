<?php

namespace App\Exports;

use App\Models\GuruMapel;
use App\Models\MstArahTujuanPembelajaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class ATPExport implements FromCollection, WithHeadings, WithTitle
{
    private array $guruMapelIds;

    public function __construct(array $guruMapelIds)
    {
        $this->guruMapelIds = $guruMapelIds;
    }

    public function collection()
    {
        return MstArahTujuanPembelajaran::with(['tujuanPembelajaran.capaianPembelajaran', 'guruMapel'])
            ->whereIn('ID_GURU_MAPEL', $this->guruMapelIds)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->get()
            ->map(function ($atp) {
                $tp = $atp->tujuanPembelajaran;
                $cp = $tp?->capaianPembelajaran;
                $gm = $atp->guruMapel;

                return [
                    $atp->ID_ATP,
                    $atp->DESKRIPSI_ATP,
                    $tp?->DESKRIPSI_TUJUAN_PEMB ?? '-',
                    $cp?->ELEMEN_CAP_PEMB ?? '-',
                    $cp?->DESKRIPSI_CAP_PEMB ?? '-',
                    $gm?->KODE_MAPEL ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID ATP',
            'Deskripsi ATP',
            'Tujuan Pembelajaran',
            'Elemen CP',
            'Deskripsi CP',
            'Kode Mapel',
        ];
    }

    public function title(): string
    {
        return 'Data ATP';
    }
}
