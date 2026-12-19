<?php

namespace App\Services;

use App\Models\PresensiSiswa;
use Illuminate\Support\Facades\DB;

class AttendanceRiskService
{

    public function getStudentAttendanceStats(array $filters = [])
    {
        $query = DB::table('presensi_siswa as ps')
            ->join('siswa_kelas as sk', 'ps.ID_SISWA_KELAS', '=', 'sk.ID_SISWA_KELAS')
            ->join('mst_siswa as s', 'sk.ID_SISWA_TETAP', '=', 's.ID_SISWA_TETAP')
            ->join('tr_jadwal as tj', 'ps.ID_TR_JADWAL', '=', 'tj.ID_TR_JADWAL')
            ->leftJoin('mst_kelas as k', 'sk.ID_KELAS', '=', 'k.ID_KELAS');


        if (!empty($filters['id_kelas'])) {
            $query->where('sk.ID_KELAS', $filters['id_kelas']);
        }


        if (!empty($filters['kode_ta'])) {
            $query->where('sk.KODE_TA', $filters['kode_ta']);
        }


        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('s.NAMA_SISWA_TETAP', 'like', "%{$search}%")
                  ->orWhere('s.NISN_SISWA', 'like', "%{$search}%");
            });
        }


        $data = $query
            ->select(
                's.ID_SISWA_TETAP',
                's.NAMA_SISWA_TETAP',
                's.NISN_SISWA',
                'k.KODE_KELAS',

                DB::raw("
                    COUNT(DISTINCT tj.TGL_JADWAL) as total_hari
                "),

                DB::raw("
                    COUNT(CASE
                        WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'H'
                        THEN 1
                    END) as total_hadir
                "),

                DB::raw("
                    COUNT(CASE
                        WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'A'
                        THEN 1
                    END) as total_alpha_mapel
                "),

                DB::raw("
                    COUNT(CASE
                        WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'I'
                        THEN 1
                    END) as total_izin
                "),

                DB::raw("
                    COUNT(CASE
                        WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'S'
                        THEN 1
                    END) as total_sakit
                "),

                DB::raw("
                    COUNT(DISTINCT CASE
                        WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'A'
                        THEN tj.TGL_JADWAL
                    END) as total_alpha_hari
                ")
            )
            ->groupBy(
                's.ID_SISWA_TETAP',
                's.NAMA_SISWA_TETAP',
                's.NISN_SISWA',
                'k.KODE_KELAS'
            )
            ->get();


        return $data->map(function ($item) {

            $attendanceRate = 0;

            if ($item->total_hari > 0) {
                $attendanceRate =
                    (($item->total_hari - $item->total_alpha_hari)
                    / $item->total_hari) * 100;
            }

            $risk = 'RENDAH';

            if (
                $item->total_alpha_hari >= 10 ||
                $attendanceRate < 75
            ) {
                $risk = 'TINGGI';
            }
            elseif (
                $item->total_alpha_hari >= 5 ||
                $attendanceRate < 85
            ) {
                $risk = 'SEDANG';
            }

            return [
                'id_siswa_tetap' => $item->ID_SISWA_TETAP,
                'nama' => $item->NAMA_SISWA_TETAP,
                'nisn' => $item->NISN_SISWA,
                'kelas' => $item->KODE_KELAS,

                'total_hari' => (int) $item->total_hari,
                'hadir' => (int) $item->total_hadir,

                'alpha_mapel' => (int) $item->total_alpha_mapel,
                'alpha_hari' => (int) $item->total_alpha_hari,

                'izin' => (int) $item->total_izin,
                'sakit' => (int) $item->total_sakit,

                'persentase_kehadiran' => round($attendanceRate, 2),

                'risk' => $risk,
            ];
        });
    }


public function classifyAttendanceRisk($student)
{
    $score = 0;

    $reasons = [];


    if ($student['alpha_hari'] >= 10) {
        $score += 40;
        $reasons[] = 'Jumlah alpha harian tinggi';
    }
    elseif ($student['alpha_hari'] >= 5) {
        $score += 20;
        $reasons[] = 'Jumlah alpha mulai meningkat';
    }

    if ($student['persentase_kehadiran'] < 75) {
        $score += 40;
        $reasons[] = 'Persentase kehadiran rendah';
    }
    elseif ($student['persentase_kehadiran'] < 85) {
        $score += 20;
        $reasons[] = 'Persentase kehadiran cukup rendah';
    }


    if (($student['alpha_berturut'] ?? 0) >= 3) {
        $score += 30;
        $reasons[] = 'Alpha berturut-turut';
    }

    $risk = 'RENDAH';

    if ($score >= 60) {
        $risk = 'TINGGI';
    }
    elseif ($score >= 30) {
        $risk = 'SEDANG';
    }

    return [
        'score' => $score,
        'risk' => $risk,
        'reasons' => $reasons,
    ];
}

    public function getClassAttendanceRecap(array $filters = [])
{
    $query = DB::table('presensi_siswa as ps')
        ->join('siswa_kelas as sk', 'ps.ID_SISWA_KELAS', '=', 'sk.ID_SISWA_KELAS')
        ->join('mst_siswa as s', 'sk.ID_SISWA_TETAP', '=', 's.ID_SISWA_TETAP')
        ->join('tr_jadwal as tj', 'ps.ID_TR_JADWAL', '=', 'tj.ID_TR_JADWAL')
        ->leftJoin('mst_kelas as k', 'sk.ID_KELAS', '=', 'k.ID_KELAS');

    /**
     * Filter kelas
     */
    if (!empty($filters['id_kelas'])) {
        $query->where('sk.ID_KELAS', $filters['id_kelas']);
    }

    /**
     * Filter tahun ajaran
     */
    if (!empty($filters['kode_ta'])) {
        $query->where('sk.KODE_TA', $filters['kode_ta']);
    }

    /**
     * Filter search
     */
    if (!empty($filters['search'])) {
        $search = $filters['search'];

        $query->where(function ($q) use ($search) {
            $q->where('s.NAMA_SISWA_TETAP', 'like', "%{$search}%")
              ->orWhere('s.NISN_SISWA', 'like', "%{$search}%");
        });
    }

    $data = $query
        ->select(
            's.ID_SISWA_TETAP',
            's.NISN_SISWA',
            's.NAMA_SISWA_TETAP',
            'k.KODE_KELAS',

            DB::raw("
                COUNT(CASE
                    WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'H'
                    THEN 1
                END) as jumlah_hadir
            "),

            DB::raw("
                COUNT(CASE
                    WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'I'
                    THEN 1
                END) as jumlah_izin
            "),

            DB::raw("
                COUNT(CASE
                    WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'S'
                    THEN 1
                END) as jumlah_sakit
            "),

            DB::raw("
                COUNT(CASE
                    WHEN UPPER(ps.STATUS_PRESENSI_SISWA) = 'A'
                    THEN 1
                END) as jumlah_alpha
            ")
        )
        ->groupBy(
            's.ID_SISWA_TETAP',
            's.NISN_SISWA',
            's.NAMA_SISWA_TETAP',
            'k.KODE_KELAS'
        )
        ->orderBy('s.NAMA_SISWA_TETAP')
        ->get();

    return $data->values()->map(function ($item, $index) {

        $hadir = (int) $item->jumlah_hadir;
        $izin = (int) $item->jumlah_izin;
        $sakit = (int) $item->jumlah_sakit;
        $alpha = (int) $item->jumlah_alpha;

        $total = $hadir + $izin + $sakit + $alpha;

        $persentase = 100;

        if ($total > 0) {
            $persentase = ($hadir / $total) * 100;
        }

        $status = 'AMAN';

        if ($alpha >= 10 || $persentase < 75) {
            $status = 'TINGGI';
        }
        elseif ($alpha >= 5 || $persentase < 85) {
            $status = 'SEDANG';
        }

        return [
            'no' => $index + 1,

            'id_siswa_tetap' => $item->ID_SISWA_TETAP,
            'nisn' => $item->NISN_SISWA,
            'nama' => $item->NAMA_SISWA_TETAP,
            'kelas' => $item->KODE_KELAS,

            'hadir' => $hadir,
            'izin' => $izin,
            'sakit' => $sakit,
            'alpha' => $alpha,

            'persentase_kehadiran' => round($persentase, 2),

            'status' => $status,
        ];
    });
}
}