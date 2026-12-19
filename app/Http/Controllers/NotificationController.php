<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\MstSiswa;
use App\Models\PengajuanMitra;
use App\Models\PresensiSiswa;
use App\Models\PklSiswa;
use App\Models\RefTa;
use App\Models\SiswaKelas;
use App\Models\TrJadwal;
use App\Models\TrLessonPlan;
use App\Support\ResolvesUserContext;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    use ResolvesUserContext;

    public function index(Request $request)
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        $limit = (int) $request->input('limit', 15);
        $user = $request->user();
        $items = collect();

        if ($user instanceof Karyawan) {
            $roles = $this->getRoles($user);

            if ($this->hasAnyRole($roles, ['guru', 'waka', 'kepsek', 'wali_kelas'])) {
                $items = $items->merge($this->buildLessonPlanNotifications($user, $roles, $limit));
            }

            if (in_array('koordinator_pkl', $roles, true)) {
                $items = $items->merge($this->buildKoordinatorPklNotifications());
            }

            if (in_array('guru', $roles, true)) {
                $items = $items->merge($this->buildGuruAlphaNotifications($user));
            }

            if (in_array('wali_kelas', $roles, true)) {
                $items = $items->merge($this->buildWaliKelasAlphaNotifications($user));
            }
        }

        if ($user instanceof MstSiswa) {
            $items = $items->merge($this->buildSiswaAlphaNotifications($user));
        }

        $data = $items
            ->sortByDesc(fn (array $item) => (string) ($item['occurred_at'] ?? ''))
            ->values()
            ->take($limit)
            ->values()
            ->all();

        return response()->json([
            'message' => 'Pusat notifikasi berhasil diambil.',
            'data' => $data,
        ]);
    }

    private function buildLessonPlanNotifications(Karyawan $user, array $roles, int $limit): Collection
    {
        $query = TrLessonPlan::with(['atp.guruMapel.guru', 'mapel', 'kelas', 'validator'])
            ->whereNotNull('STATUS_LESSON_PLAN');

        if (in_array('kepsek', $roles, true)) {
            $query->where('STATUS_LESSON_PLAN', 'Draft');
        } elseif (in_array('waka', $roles, true)) {
            $query->whereIn('STATUS_LESSON_PLAN', ['Diajukan', 'Disetujui', 'Ditolak']);
        } elseif ($this->hasAnyRole($roles, ['guru', 'wali_kelas'])) {
            $query->whereHas('atp.guruMapel', function ($sub) use ($user) {
                $sub->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            })->whereIn('STATUS_LESSON_PLAN', ['Disetujui', 'Ditolak']);
        } else {
            return collect();
        }

        return $query->orderByDesc('ID_LESSON_PLAN')
            ->limit($limit)
            ->get()
            ->map(function (TrLessonPlan $item) use ($roles) {
                $guru = optional(optional(optional($item->atp)->guruMapel)->guru)->NAMA_KARYAWAN;
                $status = (string) ($item->STATUS_LESSON_PLAN ?? '-');

                return [
                    'id' => 'lesson-plan-' . $item->ID_LESSON_PLAN,
                    'notification_type' => 'lesson_plan_status',
                    'notification_title' => in_array('kepsek', $roles, true)
                        ? 'Draft Lesson Plan Menunggu Review'
                        : 'Update Validasi Lesson Plan',
                    'notification_message' => $this->buildLessonPlanMessage($item, $guru, $roles),
                    'severity' => $status === 'Ditolak' ? 'critical' : ($status === 'Disetujui' ? 'info' : 'warning'),
                    'audience' => in_array('kepsek', $roles, true)
                        ? ['kepsek']
                        : ($this->hasAnyRole($roles, ['guru', 'wali_kelas']) ? ['guru', 'wali_kelas'] : ['waka']),
                    'occurred_at' => $this->normalizeDateTime($item->TGL_MULAI_LESSON_PLAN),
                    'status_lesson_plan' => $status,
                    'id_lesson_plan' => $item->ID_LESSON_PLAN,
                    'kode_mapel' => $item->KODE_MAPEL,
                    'nama_mapel' => optional($item->mapel)->NAMA_MAPEL,
                    'kode_kelas' => optional($item->kelas)->KODE_KELAS,
                    'nama_guru' => $guru,
                    'tgl_mulai_lesson_plan' => $item->TGL_MULAI_LESSON_PLAN,
                    'tgl_selesai_lesson_plan' => $item->TGL_SELESAI_LESSON_PLAN,
                ];
            });
    }

    private function buildKoordinatorPklNotifications(): Collection
    {
        $items = collect();

        if (Schema::hasTable('pengajuan_mitra')) {
            $pengajuanBaru = PengajuanMitra::with(['siswa', 'mitraPkl'])
                ->where('STATUS_PENGAJUAN', PengajuanMitra::STATUS_PENGAJUAN)
                ->latest()
                ->get();

            if ($pengajuanBaru->isNotEmpty()) {
                /** @var PengajuanMitra $latestPengajuan */
                $latestPengajuan = $pengajuanBaru->first();

                $items->push([
                    'id' => 'pkl-pengajuan-mitra-baru',
                    'notification_type' => 'pkl_pengajuan_mitra_baru',
                    'notification_title' => 'Pengajuan Mitra Baru',
                    'notification_message' => 'Ada ' . $pengajuanBaru->count() . ' pengajuan mitra yang menunggu verifikasi koordinator PKL.',
                    'severity' => 'warning',
                    'audience' => ['koordinator_pkl'],
                    'occurred_at' => $this->normalizeDateTime(optional($latestPengajuan->created_at)->toDateTimeString()),
                    'count' => $pengajuanBaru->count(),
                    'student_name' => optional($latestPengajuan->siswa)->NAMA_SISWA_TETAP,
                    'nama_mitra' => optional($latestPengajuan->mitraPkl)->NAMA_MITRA_PKL,
                    'status_pengajuan' => $latestPengajuan->STATUS_PENGAJUAN,
                ]);
            }
        }

        $laporanMasuk = PklSiswa::with(['siswa', 'mitra'])
            ->whereNotNull('LINK_LAPORAN_PKL')
            ->whereIn('STATUS_PKL_SISWA', ['Aktif', 'ACC Pembimbing'])
            ->where('STATUS_PKL_SISWA', '!=', 'Dibatalkan')
            ->orderByDesc('ID_PKL_SISWA')
            ->get();

        if ($laporanMasuk->isNotEmpty()) {
            /** @var PklSiswa $latestLaporan */
            $latestLaporan = $laporanMasuk->first();

            $items->push([
                'id' => 'pkl-laporan-masuk',
                'notification_type' => 'pkl_laporan_masuk',
                'notification_title' => 'Laporan PKL Masuk',
                'notification_message' => 'Ada ' . $laporanMasuk->count() . ' laporan PKL yang sudah diunggah dan perlu dipantau proses verifikasinya.',
                'severity' => 'info',
                'audience' => ['koordinator_pkl'],
                'occurred_at' => now()->toDateTimeString(),
                'count' => $laporanMasuk->count(),
                'student_name' => optional($latestLaporan->siswa)->NAMA_SISWA_TETAP,
                'nama_mitra' => optional($latestLaporan->mitra)->NAMA_MITRA_PKL,
                'status_pkl' => $latestLaporan->STATUS_PKL_SISWA,
            ]);
        }

        $belumDiplot = PklSiswa::with('siswa')
            ->whereNull('ID_MITRA_PKL')
            ->where('STATUS_PKL_SISWA', '!=', 'Dibatalkan')
            ->orderByDesc('ID_PKL_SISWA')
            ->get();

        if ($belumDiplot->isNotEmpty()) {
            /** @var PklSiswa $latestBelumDiplot */
            $latestBelumDiplot = $belumDiplot->first();

            $items->push([
                'id' => 'pkl-siswa-belum-diplot',
                'notification_type' => 'pkl_siswa_belum_diplot',
                'notification_title' => 'Siswa Belum Diplot',
                'notification_message' => 'Ada ' . $belumDiplot->count() . ' siswa PKL yang belum mendapat penempatan mitra.',
                'severity' => 'critical',
                'audience' => ['koordinator_pkl'],
                'occurred_at' => now()->toDateTimeString(),
                'count' => $belumDiplot->count(),
                'student_name' => optional($latestBelumDiplot->siswa)->NAMA_SISWA_TETAP,
                'status_pkl' => $latestBelumDiplot->STATUS_PKL_SISWA,
            ]);
        }

        $belumAdaPembimbing = PklSiswa::with(['siswa', 'mitra'])
            ->whereNotNull('ID_MITRA_PKL')
            ->whereNull('NIP_KARYAWAN')
            ->where('STATUS_PKL_SISWA', '!=', 'Dibatalkan')
            ->orderByDesc('ID_PKL_SISWA')
            ->get();

        if ($belumAdaPembimbing->isNotEmpty()) {
            /** @var PklSiswa $latestBelumAdaPembimbing */
            $latestBelumAdaPembimbing = $belumAdaPembimbing->first();

            $items->push([
                'id' => 'pkl-guru-pendamping-belum-ditetapkan',
                'notification_type' => 'pkl_guru_pendamping_belum_ditetapkan',
                'notification_title' => 'Guru Pendamping Belum Ditetapkan',
                'notification_message' => 'Ada ' . $belumAdaPembimbing->count() . ' siswa PKL yang sudah punya mitra tetapi belum memiliki guru pendamping.',
                'severity' => 'warning',
                'audience' => ['koordinator_pkl'],
                'occurred_at' => now()->toDateTimeString(),
                'count' => $belumAdaPembimbing->count(),
                'student_name' => optional($latestBelumAdaPembimbing->siswa)->NAMA_SISWA_TETAP,
                'nama_mitra' => optional($latestBelumAdaPembimbing->mitra)->NAMA_MITRA_PKL,
                'status_pkl' => $latestBelumAdaPembimbing->STATUS_PKL_SISWA,
            ]);
        }

        $nilaiBelumMasuk = PklSiswa::with(['siswa', 'mitra', 'pembimbing'])
            ->whereNotNull('ID_MITRA_PKL')
            ->whereNotNull('NIP_KARYAWAN')
            ->whereNull('NILAI_PKL')
            ->where('STATUS_PKL_SISWA', '!=', 'Dibatalkan')
            ->orderByDesc('ID_PKL_SISWA')
            ->get();

        if ($nilaiBelumMasuk->isNotEmpty()) {
            /** @var PklSiswa $latestNilaiBelumMasuk */
            $latestNilaiBelumMasuk = $nilaiBelumMasuk->first();

            $items->push([
                'id' => 'pkl-nilai-belum-diinput',
                'notification_type' => 'pkl_nilai_belum_diinput',
                'notification_title' => 'Nilai PKL Belum Diinput',
                'notification_message' => 'Ada ' . $nilaiBelumMasuk->count() . ' siswa PKL yang sudah aktif dengan pembimbing tetapi nilai akhirnya belum diinput.',
                'severity' => 'warning',
                'audience' => ['koordinator_pkl'],
                'occurred_at' => now()->toDateTimeString(),
                'count' => $nilaiBelumMasuk->count(),
                'student_name' => optional($latestNilaiBelumMasuk->siswa)->NAMA_SISWA_TETAP,
                'nama_mitra' => optional($latestNilaiBelumMasuk->mitra)->NAMA_MITRA_PKL,
                'nama_pembimbing' => optional($latestNilaiBelumMasuk->pembimbing)->NAMA_KARYAWAN,
                'status_pkl' => $latestNilaiBelumMasuk->STATUS_PKL_SISWA,
            ]);
        }

        return $items;
    }

    private function buildSiswaAlphaNotifications(MstSiswa $user): Collection
    {
        $siswaKelas = $this->resolveActiveSiswaKelas($user);

        if (! $siswaKelas) {
            return collect();
        }

        $records = $this->baseAlphaQuery()
            ->where('ID_SISWA_KELAS', $siswaKelas->ID_SISWA_KELAS)
            ->orderByDesc('ID_PRESENSI_SISWA')
            ->get();

        $alert = $this->buildAlphaAlert(
            $records,
            'siswa',
            'siswa-' . $siswaKelas->ID_SISWA_KELAS
        );

        return $alert ? collect([$alert]) : collect();
    }

    private function buildGuruAlphaNotifications(Karyawan $user): Collection
    {
        $currentTa = $this->resolveCurrentTaCode();

        $query = $this->baseAlphaQuery()
            ->whereHas('jadwal', function ($sub) use ($user) {
                $sub->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            });

        if ($currentTa !== null) {
            $query->whereHas('siswaKelas', function ($sub) use ($currentTa) {
                $sub->where('KODE_TA', $currentTa);
            });
        }

        return $query->get()
            ->groupBy(function (PresensiSiswa $item) {
                return implode('|', [
                    $item->ID_SISWA_KELAS,
                    (string) optional($item->jadwal)->KODE_MAPEL,
                ]);
            })
            ->map(function (Collection $items, string $groupKey) {
                return $this->buildAlphaAlert($items, 'guru', 'guru-' . $groupKey);
            })
            ->filter()
            ->values();
    }

    private function buildWaliKelasAlphaNotifications(Karyawan $user): Collection
    {
        $classIds = TrJadwal::query()
            ->where('NIP_KARYAWAN', $user->NIP_KARYAWAN)
            ->whereNotNull('ID_KELAS')
            ->pluck('ID_KELAS')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($classIds)) {
            return collect();
        }

        $currentTa = $this->resolveCurrentTaCode();

        $query = $this->baseAlphaQuery()
            ->whereHas('jadwal', function ($sub) use ($classIds) {
                $sub->whereIn('ID_KELAS', $classIds);
            });

        if ($currentTa !== null) {
            $query->whereHas('siswaKelas', function ($sub) use ($currentTa) {
                $sub->where('KODE_TA', $currentTa);
            });
        }

        return $query->get()
            ->groupBy('ID_SISWA_KELAS')
            ->map(function (Collection $items, $groupKey) {
                return $this->buildAlphaAlert($items, 'wali_kelas', 'wali-' . $groupKey);
            })
            ->filter()
            ->values();
    }

    private function baseAlphaQuery()
    {
        return PresensiSiswa::with([
            'jadwal.mapel',
            'jadwal.guru',
            'jadwal.kelas',
            'siswaKelas.siswa',
            'siswaKelas.kelas',
        ])->where('STATUS_PRESENSI_SISWA', 'A');
    }

    private function buildAlphaAlert(Collection $items, string $audienceRole, string $id): ?array
    {
        if ($items->isEmpty()) {
            return null;
        }

        $totalAlpha = $items->count();
        $distinctDates = $items->map(function (PresensiSiswa $item) {
            return optional($item->jadwal)->TGL_JADWAL;
        })->filter()->unique()->sort()->values()->all();

        $maxConsecutiveDays = $this->calculateMaxConsecutiveDays($distinctDates);

        if ($totalAlpha < 10 && $maxConsecutiveDays < 3) {
            return null;
        }

        /** @var PresensiSiswa $latest */
        $latest = $items->sortByDesc(function (PresensiSiswa $item) {
            return (string) optional($item->jadwal)->TGL_JADWAL;
        })->first();

        $siswa = optional(optional($latest)->siswaKelas)->siswa;
        $kelas = optional(optional($latest)->siswaKelas)->kelas;
        $jadwal = optional($latest)->jadwal;
        $mapel = optional($jadwal)->mapel;
        $guru = optional($jadwal)->guru;
        $latestDate = optional($jadwal)->TGL_JADWAL;
        $severity = $totalAlpha >= 10 ? 'critical' : 'warning';

        return [
            'id' => 'alpha-alert-' . $id,
            'notification_type' => 'alpha_alert',
            'notification_title' => $this->resolveAlphaTitle($audienceRole),
            'notification_message' => $this->buildAlphaMessage(
                $audienceRole,
                (string) ($siswa->NAMA_SISWA_TETAP ?? 'Siswa'),
                $totalAlpha,
                $maxConsecutiveDays
            ),
            'severity' => $severity,
            'audience' => [$audienceRole],
            'occurred_at' => $this->normalizeDateTime($latestDate),
            'student_name' => $siswa->NAMA_SISWA_TETAP ?? '-',
            'nisn' => $siswa->NISN_SISWA ?? '-',
            'id_siswa_kelas' => $latest->ID_SISWA_KELAS,
            'kode_kelas' => $kelas->KODE_KELAS ?? optional($jadwal->kelas)->KODE_KELAS,
            'kode_mapel' => $jadwal->KODE_MAPEL,
            'nama_mapel' => $mapel->NAMA_MAPEL ?? null,
            'nama_guru' => $guru->NAMA_KARYAWAN ?? null,
            'total_alpha' => $totalAlpha,
            'max_consecutive_alpha_days' => $maxConsecutiveDays,
            'latest_alpha_date' => $latestDate,
        ];
    }

    private function resolveActiveSiswaKelas(MstSiswa $user): ?SiswaKelas
    {
        $currentTa = $this->resolveCurrentTaCode();

        $query = SiswaKelas::with('kelas')
            ->where('ID_SISWA_TETAP', $user->ID_SISWA_TETAP);

        if ($currentTa !== null) {
            $active = (clone $query)->where('KODE_TA', $currentTa)->first();

            if ($active) {
                return $active;
            }
        }

        return $query
            ->orderByDesc('KODE_TA')
            ->orderByDesc('ID_SISWA_KELAS')
            ->first();
    }

    private function resolveCurrentTaCode(): ?int
    {
        $value = RefTa::query()
            ->where('IS_CURRENT', 1)
            ->value('KODE_TA');

        return $value !== null ? (int) $value : null;
    }

    private function calculateMaxConsecutiveDays(array $dates): int
    {
        if (empty($dates)) {
            return 0;
        }

        $streak = 1;
        $maxStreak = 1;
        $previous = Carbon::parse((string) $dates[0])->startOfDay();

        for ($index = 1, $count = count($dates); $index < $count; $index++) {
            $current = Carbon::parse((string) $dates[$index])->startOfDay();

            if ($previous->diffInDays($current) === 1) {
                $streak++;
                $maxStreak = max($maxStreak, $streak);
            } elseif (! $previous->equalTo($current)) {
                $streak = 1;
            }

            $previous = $current;
        }

        return $maxStreak;
    }

    private function normalizeDateTime(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        return Carbon::parse($date)->toDateTimeString();
    }

    private function hasAnyRole(array $userRoles, array $targetRoles): bool
    {
        foreach ($targetRoles as $role) {
            if (in_array($role, $userRoles, true)) {
                return true;
            }
        }

        return false;
    }

    private function buildLessonPlanMessage(TrLessonPlan $item, ?string $guru, array $roles = []): string
    {
        $status = (string) ($item->STATUS_LESSON_PLAN ?? '-');
        $mapel = optional($item->mapel)->NAMA_MAPEL ?? $item->KODE_MAPEL ?? 'mapel';
        $kelas = optional($item->kelas)->KODE_KELAS ?? 'kelas';
        $guruLabel = $guru ? ' oleh ' . $guru : '';

        if (in_array('kepsek', $roles, true) && $status === 'Draft') {
            return sprintf(
                'Draft lesson plan untuk %s di %s%s menunggu review kepala sekolah.',
                $mapel,
                $kelas,
                $guruLabel
            );
        }

        return sprintf(
            'Lesson plan %s untuk %s di %s%s.',
            strtolower($status),
            $mapel,
            $kelas,
            $guruLabel
        );
    }

    private function resolveAlphaTitle(string $audienceRole): string
    {
        return match ($audienceRole) {
            'siswa' => 'Peringatan Kehadiran',
            'wali_kelas' => 'Deteksi Siswa Sering Alpha',
            default => 'Peringatan Alpha Siswa',
        };
    }

    private function buildAlphaMessage(string $audienceRole, string $studentName, int $totalAlpha, int $maxConsecutiveDays): string
    {
        $triggerParts = [];

        if ($maxConsecutiveDays >= 3) {
            $triggerParts[] = $maxConsecutiveDays . ' hari berturut-turut';
        }

        if ($totalAlpha >= 10) {
            $triggerParts[] = 'total alpha ' . $totalAlpha . ' kali';
        }

        $triggerLabel = implode(' dan ', $triggerParts);

        return match ($audienceRole) {
            'siswa' => 'Catatan kehadiran Anda perlu diperhatikan karena mencapai ' . $triggerLabel . '.',
            'wali_kelas' => $studentName . ' terdeteksi sering alpha dengan ' . $triggerLabel . '.',
            default => $studentName . ' terdeteksi sering alpha pada mapel terkait dengan ' . $triggerLabel . '.',
        };
    }
}
