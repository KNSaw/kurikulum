<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardWakaKurikulumController extends Controller
{
    private function whereActive($query, string $column): void
    {
        $query->where(function ($innerQuery) use ($column) {
            $innerQuery->whereNull($column)->orWhere($column, 0);
        });
    }

    public function index(): JsonResponse
    {
        $distribusiSiswa = DB::table('siswa_kelas as sk')
            ->join('mst_kelas as k', 'k.ID_KELAS', '=', 'sk.ID_KELAS')
            ->leftJoin('mst_siswa as s', 's.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
            ->where(fn ($query) => $this->whereActive($query, 'k.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 's.IS_DELETE'))
            ->select(
                'k.KODE_KELAS as nama_kelas',
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(s.GENDER_SISWA, '')) = 'L' THEN 1 ELSE 0 END) as laki_laki"),
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(s.GENDER_SISWA, '')) = 'P' THEN 1 ELSE 0 END) as perempuan")
            )
            ->groupBy('k.KODE_KELAS')
            ->orderBy('k.KODE_KELAS')
            ->get();

        $visualisasiGuru = DB::table('guru_mapel as gm')
            ->join('mst_mapel as m', 'm.KODE_MAPEL', '=', 'gm.KODE_MAPEL')
            ->leftJoin('mst_karyawan as k', 'k.NIP_KARYAWAN', '=', 'gm.NIP_KARYAWAN')
            ->where(fn ($query) => $this->whereActive($query, 'm.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 'k.IS_DELETE'))
            ->select('m.NAMA_MAPEL as nama_mapel', DB::raw('COUNT(DISTINCT gm.NIP_KARYAWAN) as jumlah'))
            ->groupBy('m.NAMA_MAPEL')
            ->orderBy('m.NAMA_MAPEL')
            ->get();

        $rekapKehadiran = DB::table('presensi_siswa')
            ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'presensi_siswa.ID_SISWA_KELAS')
            ->join('mst_kelas as k', 'k.ID_KELAS', '=', 'sk.ID_KELAS')
            ->join('mst_siswa as s', 's.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
            ->where(fn ($query) => $this->whereActive($query, 'k.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 's.IS_DELETE'))
            ->select(
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(STATUS_PRESENSI_SISWA, '')) = 'H' THEN 1 ELSE 0 END) as hadir"),
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(STATUS_PRESENSI_SISWA, '')) = 'I' THEN 1 ELSE 0 END) as izin"),
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(STATUS_PRESENSI_SISWA, '')) = 'S' THEN 1 ELSE 0 END) as sakit"),
                DB::raw("SUM(CASE WHEN UPPER(COALESCE(STATUS_PRESENSI_SISWA, '')) = 'A' THEN 1 ELSE 0 END) as alfa")
            )
            ->first();

        $statistikNilai = DB::table('dt_nilai')
            ->join('siswa_kelas as sk', 'sk.ID_SISWA_KELAS', '=', 'dt_nilai.ID_SISWA_KELAS')
            ->join('mst_kelas as k', 'k.ID_KELAS', '=', 'sk.ID_KELAS')
            ->join('mst_siswa as s', 's.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
            ->join('mst_mapel as m', 'm.KODE_MAPEL', '=', 'dt_nilai.KODE_MAPEL')
            ->where(fn ($query) => $this->whereActive($query, 'k.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 's.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 'm.IS_DELETE'))
            ->selectRaw('AVG(NILAI_KOMPONEN) as rata_nilai')
            ->selectRaw('MIN(NILAI_KOMPONEN) as nilai_terendah')
            ->selectRaw('MAX(NILAI_KOMPONEN) as nilai_tertinggi')
            ->selectRaw('COUNT(*) as total_nilai')
            ->first();

        $distribusiProgram = DB::table('ref_program_keahlian as rp')
            ->leftJoin('mst_mapel as mm', 'mm.ID_PROG_KEAHLIAN', '=', 'rp.ID_PROG_KEAHLIAN')
            ->where(fn ($query) => $this->whereActive($query, 'rp.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 'mm.IS_DELETE'))
            ->select(
                'rp.ID_PROG_KEAHLIAN',
                'rp.NAMA_PROG_KEAHLIAN',
                DB::raw('COUNT(mm.KODE_MAPEL) as jumlah_mapel')
            )
            ->groupBy('rp.ID_PROG_KEAHLIAN', 'rp.NAMA_PROG_KEAHLIAN')
            ->orderBy('rp.NAMA_PROG_KEAHLIAN')
            ->get();

        $totalSiswa = DB::table('siswa_kelas as sk')
            ->join('mst_kelas as k', 'k.ID_KELAS', '=', 'sk.ID_KELAS')
            ->join('mst_siswa as s', 's.ID_SISWA_TETAP', '=', 'sk.ID_SISWA_TETAP')
            ->where(fn ($query) => $this->whereActive($query, 'k.IS_DELETE'))
            ->where(fn ($query) => $this->whereActive($query, 's.IS_DELETE'))
            ->count('sk.ID_SISWA_KELAS');

        return response()->json([
            'message' => 'Data dashboard waka kurikulum berhasil diambil',
            'data' => [
                'summary_cards' => [
                    'total_siswa' => (int) $totalSiswa,
                    'rata_nilai_akademik' => round((float) ($statistikNilai->rata_nilai ?? 0), 2),
                    'total_program_keahlian' => (int) $distribusiProgram->count(),
                    'total_mapel' => (int) $distribusiProgram->sum('jumlah_mapel'),
                ],
                'visualisasi_siswa' => $distribusiSiswa,
                'visualisasi_guru' => $visualisasiGuru,
                'visualisasi_kehadiran' => [
                    'hadir' => (int) ($rekapKehadiran->hadir ?? 0),
                    'izin' => (int) ($rekapKehadiran->izin ?? 0),
                    'sakit' => (int) ($rekapKehadiran->sakit ?? 0),
                    'alfa' => (int) ($rekapKehadiran->alfa ?? 0),
                ],
                'statistik_nilai' => [
                    'rata_nilai' => round((float) ($statistikNilai->rata_nilai ?? 0), 2),
                    'nilai_terendah' => (float) ($statistikNilai->nilai_terendah ?? 0),
                    'nilai_tertinggi' => (float) ($statistikNilai->nilai_tertinggi ?? 0),
                    'total_nilai' => (int) ($statistikNilai->total_nilai ?? 0),
                ],
                'distribusi_program_keahlian' => $distribusiProgram,
            ],
        ]);
    }
}
