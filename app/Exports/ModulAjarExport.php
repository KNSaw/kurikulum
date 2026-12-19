<?php

namespace App\Exports;

use App\Models\Karyawan;
use App\Models\ModulAjar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMapping;

class ModulAjarExport implements FromCollection, WithHeadings, WithTitle, WithMapping
{
    public function __construct(
        private readonly ?string $search = null,
        private readonly ?int $idKktp = null,
        private readonly ?Karyawan $user = null,
    ) {
    }

    public function collection()
    {
        $query = ModulAjar::with(['kriteriaKetuntasan.atp.guruMapel.mapel']);

        if ($this->user) {
            $query->whereHas('kriteriaKetuntasan.atp.guruMapel', function ($q) {
                $q->where('NIP_KARYAWAN', $this->user->NIP_KARYAWAN);
            });
        }

        if ($this->idKktp !== null) {
            $query->where('ID_KKTP', $this->idKktp);
        }

        if ($this->search !== null && trim($this->search) !== '') {
            $keyword = trim($this->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('KEGIATAN_INTI', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('KEGIATAN_AWAL', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('KEGIATAN_PENUTUP', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('kriteriaKetuntasan', function ($sub) use ($keyword) {
                        $sub->where('INTERVAL_NILAI', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('DESKRIPSI_INTERVAL', 'LIKE', '%' . $keyword . '%');
                    });
            });
        }

        return $query->orderByDesc('ID_MODUL_AJAR')->get();
    }

    public function map($modul): array
    {
        return [
            $modul->ID_MODUL_AJAR,
            $modul->ID_KKTP,
            optional($modul->kriteriaKetuntasan)->ID_ATP,
            optional(optional(optional($modul->kriteriaKetuntasan)->atp)->guruMapel)->KODE_MAPEL,
            optional(optional(optional(optional($modul->kriteriaKetuntasan)->atp)->guruMapel)->mapel)->NAMA_MAPEL,
            $modul->KEGIATAN_AWAL,
            $modul->KEGIATAN_INTI,
            $modul->KEGIATAN_PENUTUP,
            $modul->LAMPIRAN_MODUL,
        ];
    }

    public function headings(): array
    {
        return [
            'ID Modul Ajar',
            'ID KKTP',
            'ID ATP',
            'Kode Mapel',
            'Nama Mapel',
            'Kegiatan Awal',
            'Kegiatan Inti',
            'Kegiatan Penutup',
            'Lampiran Modul',
        ];
    }

    public function title(): string
    {
        return 'Data Modul Ajar';
    }
}
