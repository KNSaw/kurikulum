<?php
namespace App\Exports;

use App\Models\MstCapaianPembelajaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class CapaianPembelajaranExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(
        private readonly ?string $search = null,
    ) {
    }

    public function collection()
    {
        $query = MstCapaianPembelajaran::query()
            ->where('IS_DELETE', 0);

        if ($this->search !== null && trim($this->search) !== '') {
            $keyword = trim($this->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('DESKRIPSI_CAP_PEMB', 'like', '%' . $keyword . '%')
                    ->orWhere('ELEMEN_CAP_PEMB', 'like', '%' . $keyword . '%');
            });
        }

        return $query->orderBy('ID_CAP_PEMB', 'asc')
            ->get()
            ->map(function ($cp) {
                return [
                    $cp->ID_CAP_PEMB,
                    $cp->ELEMEN_CAP_PEMB,
                    $cp->DESKRIPSI_CAP_PEMB,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID CP',
            'Elemen CP',
            'Deskripsi CP',
        ];
    }

    public function title(): string
    {
        return 'Data Capaian Pembelajaran';
    }
}
