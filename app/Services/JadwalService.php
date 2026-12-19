<?php

namespace App\Services;

use App\Models\TrJadwal;
use App\Models\TrLessonPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class JadwalService
{
    private $cache;
    private $classDistribution = [];

    private function nextJadwalId(): int
    {
        return ((int) TrJadwal::max('ID_TR_JADWAL')) + 1;
    }

    private function deleteSchedulesByClass(int $kelas): void
    {
        $jadwalIds = TrJadwal::where('ID_KELAS', $kelas)->pluck('ID_TR_JADWAL');

        if ($jadwalIds->isNotEmpty()) {
            DB::table('presensi_siswa')
                ->whereIn('ID_TR_JADWAL', $jadwalIds)
                ->delete();
        }

        TrJadwal::where('ID_KELAS', $kelas)->delete();
    }

    public function deleteScheduleById(int $id): void
    {
        DB::transaction(function () use ($id) {
            DB::table('presensi_siswa')
                ->where('ID_TR_JADWAL', $id)
                ->delete();

            TrJadwal::where('ID_TR_JADWAL', $id)->delete();
        });
    }


    public function generateGlobalSchedule($mapelConfig = [], $kelas = null, $tahunAjaran = null)
    {
        $lessonPlans = TrLessonPlan::with(['mapel.guruMapel'])
            ->when($kelas, fn($q) => $q->where('ID_KELAS', $kelas))
            ->get();

        $tasks = $this->buildTasks($lessonPlans);

        if ($kelas) {
            $this->deleteSchedulesByClass((int) $kelas);
        }

        $this->cache = collect();
        $this->classDistribution = [];

        foreach ($tasks as $task) {
            $this->generatePerTask($task);
        }

        $conflicts = $this->detectAllConflicts();

        return [
            "message" => count($conflicts) ? "Generate selesai dengan konflik" : "Generate sukses",
            "total_jadwal" => $this->cache->count(),
            "total_konflik" => count($conflicts),
            "conflicts" => $conflicts
        ];
    }


    public function getJadwalByKelas($kelas, $tahunAjaran = null)
    {
        $query = TrJadwal::with(['guru', 'mapel', 'kelas'])
            ->where('ID_KELAS', $kelas);

        return $query
            ->orderBy('HARI_JADWAL')
            ->orderBy('JAM_MULAI_MAPEL')
            ->get()
            ->map(fn($j) => $this->formatJadwal($j));
    }
    private function buildTasks($lessonPlans)
    {
        $tasks = [];

        foreach ($lessonPlans as $lp) {
            $guru = optional($lp->mapel->guruMapel->first())->NIP_KARYAWAN;
            if (!$guru) continue;

            $tasks[] = [
                'nip' => $guru,
                'mapel' => $lp->KODE_MAPEL,
                'kelas' => $lp->ID_KELAS,
                'ruangan' => 'R-DEFAULT',
                'totalJP' => $lp->mapel->TOTAL_JP ?? 0,
                'tgl_mulai' => $lp->TGL_MULAI_LESSON_PLAN,
            ];
        }

        return $tasks;
    }


    private function priorityScore($task, $hari, $jam)
    {
        $score = 0;

        if ($jam < '10:00:00') $score += 3;

        if ($task['totalJP'] >= 6 && $jam > '10:00:00') {
            $score -= 5;
        }

        if (in_array($hari, ['Senin', 'Selasa'])) {
            $score += 1;
        }

        return $score;
    }


    private function generatePerTask($task)
    {
        $jpPerPertemuan = 2;
        $totalPertemuan = ceil($task['totalJP'] / $jpPerPertemuan);

        $timeSlots = [
            ['07:00:00', '08:30:00'],
            ['08:30:00', '10:00:00'],
            ['10:15:00', '11:45:00'],
            ['12:30:00', '14:00:00'],
        ];

        $dates = $this->generateTanggalSekolah($task['tgl_mulai'], $totalPertemuan);

        foreach ($dates as $d) {

            $best = null;
            $bestScore = -INF;

            foreach ($timeSlots as $slot) {

                [$start, $end] = $slot;

                if ($this->isKonflik([
                    'nip' => $task['nip'],
                    'kelas' => $task['kelas'],
                    'ruangan' => $task['ruangan'],
                    'hari' => $d['hari'],
                    'jam_mulai' => $start,
                    'jam_selesai' => $end,
                ])) continue;

                $score =
                    $this->scoreDistribusi($task['nip'], $d['hari'], $start, $end)
                    + $this->priorityScore($task, $d['hari'], $start)
                    + $this->globalClassBalanceScore($task['kelas'], $d['hari']);

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = $slot;
                }
            }

            if ($best) {
                [$start, $end] = $best;

                $jadwal = TrJadwal::create([
                    'ID_TR_JADWAL' => $this->nextJadwalId(),
                    'NIP_KARYAWAN' => $task['nip'],
                    'KODE_MAPEL' => $task['mapel'],
                    'ID_KELAS' => $task['kelas'],
                    'HARI_JADWAL' => $d['hari'],
                    'TGL_JADWAL' => $d['tanggal'],
                    'JAM_MULAI_MAPEL' => $start,
                    'JAM_SELESAI_MAPEL' => $end,
                    'RUANGAN_MAPEL' => $task['ruangan'],
                ]);

                $this->cache->push($jadwal);

                // update distribusi kelas
                $this->classDistribution[$task['kelas']][$d['hari']] =
                    ($this->classDistribution[$task['kelas']][$d['hari']] ?? 0) + 1;
            }
        }
    }


    private function globalClassBalanceScore($kelas, $hari)
    {
        $data = $this->classDistribution[$kelas] ?? [];

        if (empty($data)) return 0;

        $avg = array_sum($data) / count($data);
        $current = $data[$hari] ?? 0;

        return -abs($current - $avg);
    }


    private function scoreDistribusi($nip, $hari, $start, $end)
    {
        $map = [];

        foreach ($this->cache as $j) {
            if ($j->NIP_KARYAWAN != $nip) continue;

            $jp = Carbon::parse($j->JAM_SELESAI_MAPEL)
                ->diffInMinutes(Carbon::parse($j->JAM_MULAI_MAPEL)) / 45;

            $map[$j->HARI_JADWAL] = ($map[$j->HARI_JADWAL] ?? 0) + $jp;
        }

        $newJP = Carbon::parse($end)
            ->diffInMinutes(Carbon::parse($start)) / 45;

        $map[$hari] = ($map[$hari] ?? 0) + $newJP;

        $avg = array_sum($map) / max(count($map), 1);

        $v = 0;
        foreach ($map as $x) {
            $v += pow($x - $avg, 2);
        }

        return -$v;
    }


    public function getKonflikDetail($j)
    {
        $buffer = 15;

        $start = Carbon::parse($j['jam_mulai'])->subMinutes($buffer);
        $end = Carbon::parse($j['jam_selesai'])->addMinutes($buffer);

        $result = [];

        foreach ($this->cache as $row) {

            if ($row->HARI_JADWAL !== $j['hari']) continue;

            $s = Carbon::parse($row->JAM_MULAI_MAPEL);
            $e = Carbon::parse($row->JAM_SELESAI_MAPEL);

            if ($s < $end && $e > $start) {

                if ($row->NIP_KARYAWAN == $j['nip']) $result[] = "Guru";
                if ($row->ID_KELAS == $j['kelas']) $result[] = "Kelas";
                if ($row->RUANGAN_MAPEL == $j['ruangan']) $result[] = "Ruangan";
            }
        }

        return array_unique($result);
    }

    public function isKonflik($j)
    {
        return !empty($this->getKonflikDetail($j));
    }


    private function generateTanggalSekolah($start, $total)
    {
        $res = [];
        $c = Carbon::parse($start);

        while (count($res) < $total) {
            if ($c->dayOfWeekIso <= 5) {
                $res[] = [
                    'tanggal' => $c->format('Y-m-d'),
                    'hari' => $c->locale('id')->dayName
                ];
            }
            $c->addDay();
        }

        return $res;
    }

    public function detectAllConflicts()
    {
        $res = [];

        foreach ($this->cache as $j) {
            $c = $this->getKonflikDetail([
                'nip' => $j->NIP_KARYAWAN,
                'kelas' => $j->ID_KELAS,
                'ruangan' => $j->RUANGAN_MAPEL,
                'hari' => $j->HARI_JADWAL,
                'jam_mulai' => $j->JAM_MULAI_MAPEL,
                'jam_selesai' => $j->JAM_SELESAI_MAPEL,
            ]);

            if ($c) {
                $res[] = [
                    'id' => $j->ID_TR_JADWAL,
                    'guru' => $j->NIP_KARYAWAN,
                    'kelas' => $j->ID_KELAS,
                    'konflik' => $c
                ];
            }
        }

        return $res;
    }

    public function getAllJadwal()
    {
        return TrJadwal::with(['guru', 'mapel', 'kelas'])
            ->orderBy('HARI_JADWAL')
            ->orderBy('JAM_MULAI_MAPEL')
            ->get()
            ->map(fn($j) => $this->formatJadwal($j));
    }

    public function formatJadwal($j)
    {
        return [
            'id' => $j->ID_TR_JADWAL,
            'hari' => $j->HARI_JADWAL,
            'tanggal' => $j->TGL_JADWAL,
            'jam' => $j->JAM_MULAI_MAPEL . ' - ' . $j->JAM_SELESAI_MAPEL,
            'guru' => $j->guru->NAMA_KARYAWAN ?? null,
            'kelas' => $j->ID_KELAS,
            'kelas_label' => $j->kelas->KODE_KELAS ?? (string) $j->ID_KELAS,
            'mapel' => $j->mapel->NAMA_MAPEL ?? null,
            'ruangan' => $j->RUANGAN_MAPEL,

            'nip_karyawan' => $j->NIP_KARYAWAN,
            'kode_mapel' => $j->KODE_MAPEL,
            'guru_options' => \App\Models\GuruMapel::where(
                'KODE_MAPEL',
                $j->KODE_MAPEL
            )
            ->with('guru')
            ->get()
            ->map(fn($g) => [
                'nip' => $g->NIP_KARYAWAN,
                'nama' => $g->guru->NAMA_KARYAWAN
            ]),
        ];
    }

    public function autoResolveConflicts($kelas, $tahunAjaran = null)
    {
        $query = TrJadwal::where('ID_KELAS', $kelas);

        $jadwals = $query->get();
        $this->cache = $jadwals;

        $conflicts = $this->detectAllConflicts();
        $resolved = 0;

        foreach ($conflicts as $conflict) {
            $jadwal = TrJadwal::find($conflict['id']);
            if (!$jadwal) continue;

            $timeSlots = [
                ['07:00:00', '08:30:00'],
                ['08:30:00', '10:00:00'],
                ['10:15:00', '11:45:00'],
                ['12:30:00', '14:00:00'],
            ];

            $hariSekolah = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            $found = false;

            foreach ($hariSekolah as $hari) {
                foreach ($timeSlots as $slot) {
                    $check = TrJadwal::where('HARI_JADWAL', $hari)
                        ->where(function ($q) use ($jadwal) {
                            $q->where('NIP_KARYAWAN', $jadwal->NIP_KARYAWAN)
                              ->orWhere('ID_KELAS', $jadwal->ID_KELAS)
                              ->orWhere('RUANGAN_MAPEL', $jadwal->RUANGAN_MAPEL);
                        })
                        ->where(function ($q) use ($slot) {
                            $q->whereBetween('JAM_MULAI_MAPEL', [$slot[0], $slot[1]])
                              ->orWhereBetween('JAM_SELESAI_MAPEL', [$slot[0], $slot[1]]);
                        })
                        ->exists();

                    if (!$check) {
                        $jadwal->update([
                            'HARI_JADWAL' => $hari,
                            'JAM_MULAI_MAPEL' => $slot[0],
                            'JAM_SELESAI_MAPEL' => $slot[1],
                        ]);
                        $resolved++;
                        $found = true;
                        break;
                    }
                }
                if ($found) break;
            }
        }

        return [
            'message' => "Auto-resolve selesai: $resolved konfliks diselesaikan",
            'total_conflicts' => count($conflicts),
            'resolved' => $resolved,
            'conflicts' => $conflicts
        ];
    }

    public function forcePlaceAndAutoFill($kelas, $tahunAjaran, $jadwalManual)
    {
        DB::beginTransaction();

        try {
            $manualCount = count($jadwalManual);

            // Delete existing jadwal untuk kelas dan TA ini
            $this->deleteSchedulesByClass((int) $kelas);

            // Insert 4 jadwal manual
            foreach ($jadwalManual as $item) {
                TrJadwal::create([
                    'ID_TR_JADWAL' => $this->nextJadwalId(),
                    'NIP_KARYAWAN' => $item['NIP_KARYAWAN'],
                    'KODE_MAPEL' => $item['KODE_MAPEL'],
                    'ID_KELAS' => $kelas,
                    'HARI_JADWAL' => $item['HARI_JADWAL'],
                    'TGL_JADWAL' => now()->toDateString(),
                    'JAM_MULAI_MAPEL' => $item['JAM_MULAI_MAPEL'],
                    'JAM_SELESAI_MAPEL' => $item['JAM_SELESAI_MAPEL'],
                    'RUANGAN_MAPEL' => $item['RUANGAN_MAPEL'],
                ]);
            }

            // Get existing lesson plans
            $lessonPlans = TrLessonPlan::with(['mapel.guruMapel'])
                ->where('ID_KELAS', $kelas)
                ->get();

            $placedMapels = collect($jadwalManual)->pluck('KODE_MAPEL')->unique();
            $remainingLPs = $lessonPlans->reject(fn($lp) => $placedMapels->contains($lp->KODE_MAPEL));

            $this->cache = TrJadwal::where('ID_KELAS', $kelas)->get();
            $this->classDistribution = [];

            // Auto-fill sisa dengan 5 hari
            foreach ($remainingLPs as $lp) {
                $guru = optional($lp->mapel->guruMapel->first())->NIP_KARYAWAN;
                if (!$guru) continue;

                $task = [
                    'nip' => $guru,
                    'mapel' => $lp->KODE_MAPEL,
                    'kelas' => $kelas,
                    'ruangan' => 'R-DEFAULT',
                    'totalJP' => $lp->mapel->TOTAL_JP ?? 2,
                    'tgl_mulai' => now()->toDateString(),
                ];

                $jpPerPertemuan = 2;
                $totalPertemuan = ceil($task['totalJP'] / $jpPerPertemuan);
                $dates = array_slice($this->generateTanggalSekolah(now()->toDateString(), 5), 0, $totalPertemuan);

                foreach ($dates as $d) {
                    $timeSlots = [
                        ['07:00:00', '08:30:00'],
                        ['08:30:00', '10:00:00'],
                        ['10:15:00', '11:45:00'],
                        ['12:30:00', '14:00:00'],
                    ];

                    foreach ($timeSlots as $slot) {
                        if (!$this->isKonflik([
                            'nip' => $task['nip'],
                            'kelas' => $task['kelas'],
                            'ruangan' => $task['ruangan'],
                            'hari' => $d['hari'],
                            'jam_mulai' => $slot[0],
                            'jam_selesai' => $slot[1],
                        ])) {
                            TrJadwal::create([
                                'ID_TR_JADWAL' => $this->nextJadwalId(),
                                'NIP_KARYAWAN' => $task['nip'],
                                'KODE_MAPEL' => $task['mapel'],
                                'ID_KELAS' => $task['kelas'],
                                'HARI_JADWAL' => $d['hari'],
                                'TGL_JADWAL' => $d['tanggal'],
                                'JAM_MULAI_MAPEL' => $slot[0],
                                'JAM_SELESAI_MAPEL' => $slot[1],
                                'RUANGAN_MAPEL' => $task['ruangan'],
                            ]);
                            $this->cache->push(TrJadwal::orderBy('ID_TR_JADWAL', 'desc')->first());
                            break;
                        }
                    }
                }
            }

            DB::commit();

            $finalJadwal = TrJadwal::where('ID_KELAS', $kelas)
                ->with(['guru', 'mapel'])
                ->get()
                ->map(fn($j) => $this->formatJadwal($j));

            return [
                'message' => 'Force place + auto-fill selesai',
                'manual_placed' => $manualCount,
                'auto_filled' => max($finalJadwal->count() - $manualCount, 0),
                'total' => $finalJadwal->count(),
                'data' => $finalJadwal
            ];

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
