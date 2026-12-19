<?php

namespace App\Http\Controllers;

use App\Models\GuruMapel;
use App\Models\MstArahTujuanPembelajaran;
use App\Models\MstTujuanPembelajaran;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ATPController extends Controller
{
    private function getGuruMapelIds(Request $request): array
    {
        $nip = $request->user()->NIP_KARYAWAN;

        return GuruMapel::where('NIP_KARYAWAN', $nip)
            ->pluck('ID_GURU_MAPEL')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $guruMapelIds = $this->getGuruMapelIds($request);

        if (empty($guruMapelIds)) {
            return response()->json([
                'message' => 'Data ATP berhasil diambil.',
                'data' => [],
            ]);
        }

        $query = MstArahTujuanPembelajaran::with(['tujuanPembelajaran.capaianPembelajaran', 'guruMapel.mapel'])
            ->whereIn('ID_GURU_MAPEL', $guruMapelIds)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            });

        if ($request->filled('search')) {
            $keyword = trim((string) $request->search);

            $query->where(function ($q) use ($keyword) {
                $q->where('DESKRIPSI_ATP', 'like', '%' . $keyword . '%')
                    ->orWhere('ID_ATP', $keyword)
                    ->orWhereHas('tujuanPembelajaran', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_TUJUAN_PEMB', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('tujuanPembelajaran.capaianPembelajaran', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_CAP_PEMB', 'like', '%' . $keyword . '%')
                            ->orWhere('ELEMEN_CAP_PEMB', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('guruMapel.mapel', function ($sub) use ($keyword) {
                        $sub->where('KODE_MAPEL', 'like', '%' . $keyword . '%')
                            ->orWhere('NAMA_MAPEL', 'like', '%' . $keyword . '%');
                    });
            });
        }

        $data = $query->orderByDesc('ID_ATP')
            ->get()
            ->map(fn (MstArahTujuanPembelajaran $atp) => $this->formatATP($atp))
            ->values();

        return response()->json([
            'message' => 'Data ATP berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tujuan_pemb' => 'required|integer|exists:mst_tujuan_pembelajaran,ID_TUJUAN_PEMB',
            'id_guru_mapel' => 'nullable|integer',
            'deskripsi_atp' => 'required|string|max:254',
        ]);

        $guruMapelIds = $this->getGuruMapelIds($request);

        if (empty($guruMapelIds)) {
            return response()->json([
                'message' => 'Guru tidak memiliki data guru mapel.',
            ], 422);
        }

        $idGuruMapel = $this->resolveGuruMapelId($validated['id_guru_mapel'] ?? null, $guruMapelIds);

        if ($idGuruMapel === null) {
            return response()->json([
                'message' => 'ID guru mapel wajib dipilih karena akun Anda memiliki lebih dari satu mapel.',
            ], 422);
        }

        if (! in_array($idGuruMapel, $guruMapelIds, true)) {
            return response()->json([
                'message' => 'ID Guru Mapel tidak valid untuk akun Anda.',
            ], 403);
        }

        $tp = $this->getActiveTujuanPembelajaran((int) $validated['id_tujuan_pemb']);

        if (! $tp) {
            return response()->json([
                'message' => 'Tujuan Pembelajaran tidak ditemukan atau sudah dihapus.',
            ], 404);
        }

        $nextId = ((int) MstArahTujuanPembelajaran::max('ID_ATP')) + 1;

        $atp = MstArahTujuanPembelajaran::create([
            'ID_ATP' => $nextId,
            'ID_TUJUAN_PEMB' => $validated['id_tujuan_pemb'],
            'ID_GURU_MAPEL' => $idGuruMapel,
            'DESKRIPSI_ATP' => $validated['deskripsi_atp'],
            'IS_DELETE' => 0,
        ]);

        $atp->load(['tujuanPembelajaran.capaianPembelajaran', 'guruMapel.mapel']);

        return response()->json([
            'message' => 'ATP berhasil ditambahkan.',
            'data' => $this->formatATP($atp),
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $guruMapelIds = $this->getGuruMapelIds($request);

        $atp = MstArahTujuanPembelajaran::where('ID_ATP', $id)
            ->whereIn('ID_GURU_MAPEL', $guruMapelIds)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->first();

        if (! $atp) {
            return response()->json([
                'message' => 'ATP tidak ditemukan atau Anda tidak memiliki akses.',
            ], 404);
        }

        $validated = $request->validate([
            'id_tujuan_pemb' => 'sometimes|integer|exists:mst_tujuan_pembelajaran,ID_TUJUAN_PEMB',
            'deskripsi_atp' => 'sometimes|string|max:254',
        ]);

        if (isset($validated['id_tujuan_pemb'])) {
            $tp = $this->getActiveTujuanPembelajaran((int) $validated['id_tujuan_pemb']);

            if (! $tp) {
                return response()->json([
                    'message' => 'Tujuan Pembelajaran tidak ditemukan atau sudah dihapus.',
                ], 404);
            }

            $atp->ID_TUJUAN_PEMB = $validated['id_tujuan_pemb'];
        }

        if (isset($validated['deskripsi_atp'])) {
            $atp->DESKRIPSI_ATP = $validated['deskripsi_atp'];
        }

        $atp->save();
        $atp->load(['tujuanPembelajaran.capaianPembelajaran', 'guruMapel.mapel']);

        return response()->json([
            'message' => 'ATP berhasil diperbarui.',
            'data' => $this->formatATP($atp),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        $guruMapelIds = $this->getGuruMapelIds($request);

        $atp = MstArahTujuanPembelajaran::where('ID_ATP', $id)
            ->whereIn('ID_GURU_MAPEL', $guruMapelIds)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->first();

        if (! $atp) {
            return response()->json([
                'message' => 'ATP tidak ditemukan atau Anda tidak memiliki akses.',
            ], 404);
        }

        $atp->IS_DELETE = 1;
        $atp->save();

        return response()->json([
            'message' => 'ATP berhasil dihapus.',
        ]);
    }

    public function download(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        $guruMapelIds = $this->getGuruMapelIds($request);

        if (empty($guruMapelIds)) {
            return response()->json([
                'message' => 'Guru tidak memiliki data guru_mapel.',
                'data' => [],
            ]);
        }

        $rows = $this->buildExportQuery($guruMapelIds, $request->query('search'))
            ->orderByDesc('ID_ATP')
            ->get();
        $filename = 'data_atp_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsvDownload(
            $filename,
            [
                'ID ATP',
                'Deskripsi ATP',
                'Tujuan Pembelajaran',
                'Elemen CP',
                'Deskripsi CP',
                'Kode Mapel',
                'Nama Mapel',
            ],
            $rows->map(function (MstArahTujuanPembelajaran $atp) {
                $tp = $atp->tujuanPembelajaran;
                $cp = $tp?->capaianPembelajaran;
                $gm = $atp->guruMapel;

                return [
                    $atp->ID_ATP,
                    $atp->DESKRIPSI_ATP,
                    $tp?->DESKRIPSI_TUJUAN_PEMB ?? '-',
                    $cp?->ELEMEN_CAP_PEMB ?? '-',
                    $cp?->DESKRIPSI_CAP_PEMB ?? '-',
                    $gm?->KODE_MAPEL ?? '-',
                    optional($gm?->mapel)->NAMA_MAPEL ?? '-',
                ];
            })->all()
        );
    }

    private function getActiveTujuanPembelajaran(int $idTujuanPemb): ?MstTujuanPembelajaran
    {
        return MstTujuanPembelajaran::where('ID_TUJUAN_PEMB', $idTujuanPemb)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->first();
    }

    private function resolveGuruMapelId(?int $requestedId, array $guruMapelIds): ?int
    {
        if ($requestedId !== null) {
            return $requestedId;
        }

        return count($guruMapelIds) === 1 ? $guruMapelIds[0] : null;
    }

    private function buildExportQuery(array $guruMapelIds, ?string $search)
    {
        $query = MstArahTujuanPembelajaran::with(['tujuanPembelajaran.capaianPembelajaran', 'guruMapel.mapel'])
            ->whereIn('ID_GURU_MAPEL', $guruMapelIds)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            });

        if ($search !== null && trim($search) !== '') {
            $keyword = trim($search);

            $query->where(function ($q) use ($keyword) {
                $q->where('DESKRIPSI_ATP', 'like', '%' . $keyword . '%')
                    ->orWhere('ID_ATP', $keyword)
                    ->orWhereHas('tujuanPembelajaran', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_TUJUAN_PEMB', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('tujuanPembelajaran.capaianPembelajaran', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_CAP_PEMB', 'like', '%' . $keyword . '%')
                            ->orWhere('ELEMEN_CAP_PEMB', 'like', '%' . $keyword . '%');
                    })
                    ->orWhereHas('guruMapel.mapel', function ($sub) use ($keyword) {
                        $sub->where('KODE_MAPEL', 'like', '%' . $keyword . '%')
                            ->orWhere('NAMA_MAPEL', 'like', '%' . $keyword . '%');
                    });
            });
        }

        return $query;
    }

    private function streamCsvDownload(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function formatATP(MstArahTujuanPembelajaran $atp): array
    {
        $tp = $atp->tujuanPembelajaran;
        $gm = $atp->guruMapel;

        return [
            'id_atp' => $atp->ID_ATP,
            'id_tujuan_pemb' => $atp->ID_TUJUAN_PEMB,
            'id_guru_mapel' => $atp->ID_GURU_MAPEL,
            'deskripsi_atp' => $atp->DESKRIPSI_ATP,
            'tujuan_pembelajaran' => $tp ? [
                'id_tujuan_pemb' => $tp->ID_TUJUAN_PEMB,
                'deskripsi_tujuan_pemb' => $tp->DESKRIPSI_TUJUAN_PEMB,
                'capaian_pembelajaran' => $tp->capaianPembelajaran ? [
                    'id_cap_pemb' => $tp->capaianPembelajaran->ID_CAP_PEMB,
                    'deskripsi' => $tp->capaianPembelajaran->DESKRIPSI_CAP_PEMB,
                    'elemen' => $tp->capaianPembelajaran->ELEMEN_CAP_PEMB,
                ] : null,
            ] : null,
            'guru_mapel' => $gm ? [
                'id_guru_mapel' => $gm->ID_GURU_MAPEL,
                'nip_karyawan' => $gm->NIP_KARYAWAN,
                'kode_mapel' => $gm->KODE_MAPEL,
                'nama_mapel' => optional($gm->mapel)->NAMA_MAPEL,
            ] : null,
        ];
    }
}
