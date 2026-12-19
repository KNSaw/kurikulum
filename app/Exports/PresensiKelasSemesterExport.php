<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PresensiKelasSemesterExport implements FromCollection, WithHeadings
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
                'Hadir' => $row['hadir'],
                'Sakit' => $row['sakit'],
                'Izin' => $row['izin'],
                'Alpha' => $row['alpha'],
                'Total Presensi' => $row['total_presensi'],
                'Persentase Kehadiran' => $row['persentase_kehadiran'],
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
            'Hadir',
            'Sakit',
            'Izin',
            'Alpha',
            'Total Presensi',
            'Persentase Kehadiran',
        ];
    }
}
