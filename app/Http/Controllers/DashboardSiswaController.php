<?php

namespace App\Http\Controllers;

use App\Models\DtNilai;
use App\Models\MstSiswa;
use App\Models\PengajuanMitra;
use App\Models\PklSiswa;
use App\Models\PresensiSiswa;
use App\Models\RefTa;
use App\Models\SiswaKelas;
use App\Models\TrLessonPlan;
use App\Models\TrRapor;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardSiswaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var MstSiswa|null $user */
        $user = $request->user();

        if (! $user instanceof MstSiswa) {
            return response()->json([
                'message' => 'User siswa tidak ditemukan.',
            ], 403);
        }

        $siswaKelas = $this->resolveActiveSiswaKelas($user);
        $periode = $this->resolvePeriode($siswaKelas?->KODE_TA);
        $presensi = $this->buildPresensiSummary($siswaKelas?->ID_SISWA_KELAS);
        $nilaiAkademik = $this->buildNilaiAkademik($siswaKelas?->ID_SISWA_KELAS);
        $lessonPlans = $this->buildLessonPlans($siswaKelas?->ID_KELAS);
        $pkl = $this->buildPklSummary($user->ID_SISWA_TETAP);
        $pengajuanMitra = $this->buildPengajuanMitra($user->ID_SISWA_TETAP);

        return response()->json([
            'status' => 'success',
            'message' => 'Dashboard siswa berhasil diambil.',
            'data' => [
                'nama_siswa' => $user->NAMA_SISWA_TETAP ?: '-',
                'status_siswa' => $siswaKelas ? 'Aktif' : 'Belum terdaftar kelas',
                'periode_label' => $periode['label'],
                'tahun_ajaran' => $periode['tahun_ajaran'],
                'info_akademik' => [
                    'nama_lengkap' => $user->NAMA_SISWA_TETAP ?: '-',
                    'kelas' => optional($siswaKelas?->kelas)->KODE_KELAS ?: '-',
                    'jurusan' => $this->resolveJurusanLabel(optional($siswaKelas?->kelas)->KODE_KELAS),
                    'tahun_ajaran' => $periode['label'],
                ],
                'profil' => [
                    'idSiswaTetap' => $user->ID_SISWA_TETAP,
                    'namaSiswa' => $user->NAMA_SISWA_TETAP,
                    'nisn' => $user->NISN_SISWA,
                    'namaKelas' => optional($siswaKelas?->kelas)->NAMA_KELAS ?? optional($siswaKelas?->kelas)->KODE_KELAS ?? '-',
                    'idSiswaKelas' => $siswaKelas?->ID_SISWA_KELAS,
                ],
                'rekap_presensi' => $presensi,
                'kehadiran' => [
                    'totalPresensi' => $presensi['total_presensi'],
                    'hadir' => $presensi['hadir'],
                    'sakit' => $presensi['sakit'],
                    'izin' => $presensi['izin'],
                    'alpha' => $presensi['alpha'],
                    'persenHadir' => $presensi['persentase_kehadiran'],
                ],
                'peringatan_kehadiran' => [
                    'message' => $this->buildWarningMessage($presensi['alpha']),
                    'risk_label' => $this->resolveRiskLabel($presensi['alpha']),
                ],
                'nilai_akademik' => $nilaiAkademik,
                'pkl' => $pkl,
                'pengajuan_mitra' => $pengajuanMitra,
                'progress_belajar' => $nilaiAkademik['progress_belajar'],
                'pembelajaran_minggu_ini' => $lessonPlans,
            ],
        ]);
    }

    private function resolveActiveSiswaKelas(MstSiswa $user): ?SiswaKelas
    {
        $currentTa = RefTa::query()
            ->where('IS_CURRENT', 1)
            ->value('KODE_TA');

        $query = SiswaKelas::with(['kelas'])
            ->where('ID_SISWA_TETAP', $user->ID_SISWA_TETAP);

        if ($currentTa) {
            $active = (clone $query)
                ->where('KODE_TA', $currentTa)
                ->first();

            if ($active) {
                return $active;
            }
        }

        return $query
            ->orderByDesc('KODE_TA')
            ->orderByDesc('ID_SISWA_KELAS')
            ->first();
    }

    private function resolvePeriode(?int $kodeTa): array
    {
        $ta = null;

        if ($kodeTa) {
            $ta = RefTa::query()->where('KODE_TA', $kodeTa)->first();
        }

        if (! $ta) {
            $ta = RefTa::query()
                ->where('IS_CURRENT', 1)
                ->first();
        }

        $tahunAjaran = $ta?->TA ?: '-';
        $semester = $ta?->SEMESTER ?: '';

        return [
            'tahun_ajaran' => $tahunAjaran,
            'semester' => $semester,
            'label' => trim($tahunAjaran . ($semester ? ' - ' . $semester : '')),
        ];
    }

    private function buildPresensiSummary(?int $idSiswaKelas): array
    {
        if (! $idSiswaKelas) {
            return [
                'total_presensi' => 0,
                'hadir' => 0,
                'sakit' => 0,
                'izin' => 0,
                'alpha' => 0,
                'persentase_kehadiran' => 0,
            ];
        }

        $base = PresensiSiswa::query()->where('ID_SISWA_KELAS', $idSiswaKelas);

        $hadir = (clone $base)->where('STATUS_PRESENSI_SISWA', 'H')->count();
        $sakit = (clone $base)->where('STATUS_PRESENSI_SISWA', 'S')->count();
        $izin = (clone $base)->where('STATUS_PRESENSI_SISWA', 'I')->count();
        $alpha = (clone $base)->where('STATUS_PRESENSI_SISWA', 'A')->count();
        $total = $hadir + $sakit + $izin + $alpha;

        return [
            'total_presensi' => $total,
            'hadir' => $hadir,
            'sakit' => $sakit,
            'izin' => $izin,
            'alpha' => $alpha,
            'persentase_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 2) : 0,
        ];
    }

    private function buildNilaiAkademik(?int $idSiswaKelas): array
    {
        if (! $idSiswaKelas) {
            return [
                'rata_rata_mapel' => 0,
                'nilai_pkl' => 0,
                'rata_rata' => null,
                'total_mapel' => 0,
                'daftar' => [],
                'progress_belajar' => 0,
            ];
        }

        $raporAll = TrRapor::with('mapel')
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->orderByDesc('ID_TR_RAPOR')
            ->get();

        $daftarNilai = $raporAll->map(function ($item) {
            $nilai = $item->NILAI_AKHIR_MAPEL;

            return [
                'id_tr_rapor' => $item->ID_TR_RAPOR,
                'kode_mapel' => $item->KODE_MAPEL,
                'nama_mapel' => optional($item->mapel)->NAMA_MAPEL ?? $item->KODE_MAPEL,
                'nilai_akhir' => $nilai !== null ? (float) $nilai : null,
                'predikat' => $this->predikat($nilai),
                'status_rapor' => $item->STATUS_RAPOR ?? 'draft',
            ];
        });

        $nilaiValid = $daftarNilai->pluck('nilai_akhir')->filter(fn ($nilai) => $nilai !== null);
        $rataRataNilai = $nilaiValid->count() > 0 ? round((float) $nilaiValid->avg(), 2) : null;
        $totalMapel = $daftarNilai->count();
        $sudahDinilai = $daftarNilai->whereNotNull('nilai_akhir')->count();
        $progressBelajar = $totalMapel > 0 ? round(($sudahDinilai / $totalMapel) * 100) : 0;

        $rataRataRapor = TrRapor::query()
            ->where('ID_SISWA_KELAS', $idSiswaKelas)
            ->avg('NILAI_AKHIR_MAPEL');

        if ($rataRataRapor === null) {
            $rataRataRapor = DtNilai::query()
                ->where('ID_SISWA_KELAS', $idSiswaKelas)
                ->where('JENIS_NILAI', 'Nilai Akhir')
                ->avg('NILAI_KOMPONEN');
        }

        $siswaKelas = SiswaKelas::query()->find($idSiswaKelas);
        $nilaiPkl = 0;

        if ($siswaKelas) {
            $nilaiPkl = (float) (PklSiswa::query()
                ->where('ID_SISWA_TETAP', $siswaKelas->ID_SISWA_TETAP)
                ->orderByDesc('ID_PKL_SISWA')
                ->value('NILAI_PKL') ?? 0);
        }

        return [
            'rata_rata_mapel' => round((float) ($rataRataRapor ?? 0), 2),
            'nilai_pkl' => round($nilaiPkl, 2),
            'rata_rata' => $rataRataNilai,
            'total_mapel' => $totalMapel,
            'daftar' => $daftarNilai->values()->all(),
            'progress_belajar' => $progressBelajar,
        ];
    }

    private function buildPklSummary(int $idSiswaTetap): array
    {
        $pkl = PklSiswa::with(['mitra', 'pendaftaran', 'pembimbing'])
            ->where('ID_SISWA_TETAP', $idSiswaTetap)
            ->orderByDesc('ID_PKL_SISWA')
            ->first();

        return [
            'id_pkl_siswa' => $pkl?->ID_PKL_SISWA,
            'tempat' => optional($pkl?->mitra)->NAMA_MITRA_PKL ?: '-',
            'lokasi' => optional($pkl?->mitra)->ALAMAT_MITRA_PKL ?: '',
            'status' => $pkl?->STATUS_PKL ?: (optional($pkl?->pendaftaran)->STATUS_PKL ?: '-'),
            'nilai' => round((float) ($pkl?->NILAI_PKL ?? 0), 2),
            'nilai_pkl' => $pkl?->NILAI_PKL !== null ? (float) $pkl->NILAI_PKL : null,
            'nama_mitra' => optional($pkl?->mitra)->NAMA_MITRA_PKL ?? '-',
            'alamat_mitra' => optional($pkl?->mitra)->ALAMAT_MITRA_PKL ?? '-',
            'nama_pembimbing' => optional($pkl?->pembimbing)->NAMA_KARYAWAN ?? '-',
            'link_laporan' => $pkl?->LINK_LAPORAN_PKL,
        ];
    }

    private function buildPengajuanMitra(int $idSiswaTetap): array
    {
        return PengajuanMitra::with('mitraPkl')
            ->where('ID_SISWA', $idSiswaTetap)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (PengajuanMitra $item) => [
                'id_pengajuan' => $item->ID_PENGAJUAN,
                'nama_mitra' => optional($item->mitraPkl)->NAMA_MITRA_PKL ?? '-',
                'status' => $item->STATUS_PENGAJUAN,
                'catatan' => $item->CATATAN,
                'tanggal' => optional($item->created_at)?->toDateString(),
            ])
            ->values()
            ->all();
    }

    private function buildLessonPlans(?int $idKelas): array
    {
        if (! $idKelas) {
            return [];
        }

        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY)->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY)->toDateString();

        return TrLessonPlan::with(['mapel'])
            ->where('ID_KELAS', $idKelas)
            ->where('STATUS_LESSON_PLAN', 'Disetujui')
            ->whereDate('TGL_MULAI_LESSON_PLAN', '<=', $endOfWeek)
            ->whereDate('TGL_SELESAI_LESSON_PLAN', '>=', $startOfWeek)
            ->orderBy('TGL_MULAI_LESSON_PLAN')
            ->orderBy('ID_LESSON_PLAN')
            ->limit(5)
            ->get()
            ->map(function (TrLessonPlan $item) {
                return [
                    'id' => $item->ID_LESSON_PLAN,
                    'mapel' => optional($item->mapel)->NAMA_MAPEL ?: $item->KODE_MAPEL,
                    'topik' => $item->MATERI_PELAJARAN ?: '-',
                    'hari_jam' => $this->formatLessonPlanSchedule(
                        $item->TGL_MULAI_LESSON_PLAN,
                        $item->TGL_SELESAI_LESSON_PLAN
                    ),
                ];
            })
            ->values()
            ->all();
    }

    private function formatLessonPlanSchedule(?string $tglMulai, ?string $tglSelesai): string
    {
        if (! $tglMulai && ! $tglSelesai) {
            return '-';
        }

        if ($tglMulai && $tglSelesai) {
            $mulai = Carbon::parse($tglMulai)->translatedFormat('d M');
            $selesai = Carbon::parse($tglSelesai)->translatedFormat('d M');

            if ($tglMulai === $tglSelesai) {
                return $mulai;
            }

            return $mulai . ' - ' . $selesai;
        }

        return Carbon::parse($tglMulai ?: $tglSelesai)->translatedFormat('d M');
    }

    private function buildWarningMessage(int $alpha): string
    {
        if ($alpha >= 13) {
            return 'Jumlah alpha sudah melewati batas aman 13 kali per tahun ajaran.';
        }

        if ($alpha >= 11) {
            return 'Jumlah alpha mendekati batas maksimal 13 kali per tahun ajaran.';
        }

        if ($alpha >= 6) {
            return 'Jumlah alpha mulai perlu diperhatikan agar tidak melewati batas aman.';
        }

        if ($alpha > 0) {
            return 'Tetap jaga konsistensi kehadiran agar catatan presensi tetap baik.';
        }

        return '';
    }

    private function resolveRiskLabel(int $alpha): string
    {
        if ($alpha >= 13) {
            return 'Kritis';
        }

        if ($alpha >= 11) {
            return 'Berisiko';
        }

        if ($alpha >= 6) {
            return 'Waspada';
        }

        return 'Aman';
    }

    private function resolveJurusanLabel(?string $kodeKelas): string
    {
        if (! $kodeKelas) {
            return '-';
        }

        $segments = preg_split('/[\s\-\/]+/', trim($kodeKelas)) ?: [];

        return $segments[1] ?? $segments[0] ?? '-';
    }

    private function predikat(mixed $nilai): string
    {
        if ($nilai === null) {
            return '-';
        }

        $nilai = (float) $nilai;

        if ($nilai >= 90) {
            return 'A';
        }

        if ($nilai >= 80) {
            return 'B';
        }

        if ($nilai >= 70) {
            return 'C';
        }

        if ($nilai >= 60) {
            return 'D';
        }

        return 'E';
    }
}
