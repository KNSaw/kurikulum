<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NilaiKelasSemesterExport implements FromCollection, WithHeadings
{
    public function __construct(
        private readonly Collection $rows,
    ) {}

    public function collection()
    {
        return $this->rows->map(function (array $row) {
            return [
                'NISN' => $row['nisn'],
                'Nama Siswa' => $row['nama_siswa'],
                'Kelas' => $row['kode_kelas'],
                'Tahun Ajaran' => $row['tahun_ajaran'],
                'Semester' => $row['semester'],
                'Jumlah Mapel' => $row['jumlah_mapel'],
                'Rata-rata Nilai' => $row['rata_rata_nilai'],
                'Detail Nilai' => collect($row['detail_nilai'])->map(function (array $detail) {
                    return ($detail['nama_mapel'] ?? $detail['kode_mapel']) . ': ' . $detail['nilai_akhir'];
                })->implode(' | '),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'NISN',
            'Nama Siswa',
            'Kelas',
            'Tahun Ajaran',
            'Semester',
            'Jumlah Mapel',
            'Rata-rata Nilai',
            'Detail Nilai',
        ];
    }
}
