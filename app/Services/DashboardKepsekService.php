<?php

namespace App\Services;

use App\Models\GuruMapel;
use App\Models\Karyawan;
use App\Models\MstMapel;
use App\Models\MstSiswa;
use App\Models\PresensiSiswa;
use App\Models\SiswaKelas;
use App\Models\TrRapor;
use App\Models\MitraPkl;
use App\Models\PklSiswa;
use App\Models\RefTa;

class DashboardKepsekService
{
    public function getDashboard()
    {
        return [
            'jumlah_guru_per_mapel' => $this->getJumlahGuruPerMapel(),
            'performa_akademik' => $this->getPerformaAkademik(),
            'tingkat_kehadiran' => $this->getTingkatKehadiran(),
            'ringkasan_pkl' => $this->getRingkasanPkl(),
        ];
    }

    private function getJumlahGuruPerMapel()
    {
        $data = GuruMapel::select('mst_mapel.KODE_MAPEL', 'mst_mapel.NAMA_MAPEL')
            ->join('mst_mapel', 'guru_mapel.KODE_MAPEL', '=', 'mst_mapel.KODE_MAPEL')
            ->selectRaw('COUNT(DISTINCT guru_mapel.NIP_KARYAWAN) as jumlah_guru')
            ->groupBy('guru_mapel.KODE_MAPEL', 'mst_mapel.NAMA_MAPEL')
            ->orderBy('mst_mapel.NAMA_MAPEL')
            ->get();

        return [
            'data' => $data,
            'total_guru' => Karyawan::where('IS_DELETE', 0)
                ->whereIn('JABATAN_FUNGSIONAL', ['Guru Mapel', 'Guru', 'guru'])
                ->count(),
            'total_mapel' => MstMapel::where('IS_DELETE', 0)->count(),
        ];
    }

    private function getPerformaAkademik()
    {
        // Ambil semua data nilai (tanpa filter tahun ajaran)
        $rataRata = TrRapor::avg('NILAI_AKHIR_MAPEL');
        
        // Nilai tertinggi
        $nilaiTertinggi = TrRapor::max('NILAI_AKHIR_MAPEL');
        
        // Nilai terendah
        $nilaiTerendah = TrRapor::min('NILAI_AKHIR_MAPEL');
        
        // Distribusi nilai (A, B, C, D)
        $distribusi = TrRapor::selectRaw("
            CASE 
                WHEN NILAI_AKHIR_MAPEL >= 86 THEN 'A (86-100)'
                WHEN NILAI_AKHIR_MAPEL >= 71 THEN 'B (71-85)'
                WHEN NILAI_AKHIR_MAPEL >= 56 THEN 'C (56-70)'
                ELSE 'D (0-55)'
            END as grade,
            COUNT(*) as jumlah
        ")
        ->groupBy('grade')
        ->get();

        return [
            'rata_rata_sekolah' => round($rataRata ?? 0, 2),
            'nilai_tertinggi' => round($nilaiTertinggi ?? 0, 2),
            'nilai_terendah' => round($nilaiTerendah ?? 0, 2),
            'distribusi_nilai' => $distribusi,
            'total_siswa' => MstSiswa::where('IS_DELETE', 0)->count(),
            'total_data_nilai' => TrRapor::count(),
        ];
    }

    private function getTingkatKehadiran()
    {
        $kehadiran = PresensiSiswa::select('STATUS_PRESENSI_SISWA')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('STATUS_PRESENSI_SISWA')
            ->get();
        $total = $kehadiran->sum('jumlah');

        return [
            'persentase' => [
                'hadir' => $total > 0 ? round(($kehadiran->where('STATUS_PRESENSI_SISWA', 'H')->first()?->jumlah ?? 0) / $total * 100, 2) : 0,
                'sakit' => $total > 0 ? round(($kehadiran->where('STATUS_PRESENSI_SISWA', 'S')->first()?->jumlah ?? 0) / $total * 100, 2) : 0,
                'izin' => $total > 0 ? round(($kehadiran->where('STATUS_PRESENSI_SISWA', 'I')->first()?->jumlah ?? 0) / $total * 100, 2) : 0,
                'alpha' => $total > 0 ? round(($kehadiran->where('STATUS_PRESENSI_SISWA', 'A')->first()?->jumlah ?? 0) / $total * 100, 2) : 0,
            ],
            'total' => $total,
            'detail' => $kehadiran,
        ];
    }

    private function getRingkasanPkl()
    {
        $statusPkl = PklSiswa::select('STATUS_PKL')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('STATUS_PKL')
            ->get();

        return [
            'status_pkl' => $statusPkl,
            'mitra_aktif' => MitraPkl::where('STATUS_MITRA_PKL', 'Aktif')->count(),
            'total_mitra' => MitraPkl::count(),
            'rata_nilai_pkl' => round(PklSiswa::avg('NILAI_PKL') ?? 0, 2),
            'total_siswa_pkl' => PklSiswa::count(),
        ];
    }
}