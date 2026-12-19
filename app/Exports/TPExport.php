<?php

namespace App\Exports;

use App\Models\MstTujuanPembelajaran;
use App\Models\Karyawan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class TPExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(
        private readonly ?string $search = null,
        private readonly ?int $idCapPemb = null,
        private readonly ?Karyawan $user = null,
        private readonly bool $filterByCurrentGuru = false,
    ) {
    }

    public function collection()
    {
        $query = MstTujuanPembelajaran::with('capaianPembelajaran')
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            });

        if ($this->idCapPemb !== null) {
            $query->where('ID_CAP_PEMB', $this->idCapPemb);
        }

        if ($this->search !== null && trim($this->search) !== '') {
            $keyword = trim($this->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('DESKRIPSI_TUJUAN_PEMB', 'like', '%' . $keyword . '%')
                    ->orWhereHas('capaianPembelajaran', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_CAP_PEMB', 'like', '%' . $keyword . '%')
                            ->orWhere('ELEMEN_CAP_PEMB', 'like', '%' . $keyword . '%');
                    });
            });
        }

        if ($this->filterByCurrentGuru && $this->user) {
            $query->whereHas('arahTujuanPembelajaran.guruMapel', function ($q) {
                $q->where('NIP_KARYAWAN', $this->user->NIP_KARYAWAN);
            });
        }

        return $query->orderBy('ID_TUJUAN_PEMB', 'asc')
            ->get()
            ->map(function ($tp) {
                $cp = $tp->capaianPembelajaran;

                return [
                    $tp->ID_TUJUAN_PEMB,
                    $cp?->ELEMEN_CAP_PEMB ?? '-',
                    $cp?->DESKRIPSI_CAP_PEMB ?? '-',
                    $tp->DESKRIPSI_TUJUAN_PEMB,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID TP',
            'Elemen CP',
            'Deskripsi CP',
            'Deskripsi Tujuan Pembelajaran',
        ];
    }

    public function title(): string
    {
        return 'Data Tujuan Pembelajaran';
    }
}
