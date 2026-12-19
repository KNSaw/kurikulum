<?php

namespace App\Http\Controllers;

use App\Models\MstKriteriaKetuntasan;
use App\Models\MstArahTujuanPembelajaran;
use App\Http\Requests\KktpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KktpController extends Controller
{
    public function index(Request $request)
    {
        try {
            $request->validate([
                'id_atp' => 'nullable|integer',
                'search' => 'nullable|string|max:100',
            ]);

            $user = $request->user();

            $query = MstKriteriaKetuntasan::with(['atp.guruMapel.mapel', 'modulAjar'])
                ->active()
                ->whereHas('atp.guruMapel', function ($q) use ($user) {
                    $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
                });

            if ($request->has('id_atp') && $request->id_atp !== '') {
                $query->where('ID_ATP', $request->id_atp);
            }

            if ($request->has('search') && $request->search !== '') {
                $keyword = trim((string) $request->search);
                $query->where(function ($q) use ($keyword) {
                    $q->where('ID_ATP', $keyword)
                        ->orWhere('INTERVAL_NILAI', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('DESKRIPSI_INTERVAL', 'LIKE', '%' . $keyword . '%')
                        ->orWhereHas('atp', function ($sub) use ($keyword) {
                            $sub->where('DESKRIPSI_ATP', 'LIKE', '%' . $keyword . '%');
                        })
                        ->orWhereHas('atp.guruMapel.mapel', function ($sub) use ($keyword) {
                            $sub->where('NAMA_MAPEL', 'LIKE', '%' . $keyword . '%');
                        });
                });
            }

            $kktp = $query->orderBy('INTERVAL_NILAI', 'asc')->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Data KKTP berhasil diambil',
                'data' => $kktp->map(fn (MstKriteriaKetuntasan $item) => $this->transformItem($item))->values(),
            ], 200);
        } catch (\Exception $e) {
            \Log::error('KKTP index error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function store(KktpRequest $request)
    {
        try {
            $user = $request->user();
            $atp = $this->getOwnedAtp((int) $request->id_atp, $user->NIP_KARYAWAN);

            if (! $atp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'ATP tidak ditemukan atau bukan milik guru yang sedang login.',
                ], 403);
            }

            $modulExists = DB::table('modul_ajar')
                ->where('ID_MODUL_AJAR', $request->id_modul_ajar)
                ->exists();

            if (! $modulExists) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'ID Modul Ajar tidak ditemukan.',
                ], 422);
            }

            // Validasi apakah kombinasi ID_ATP dan ID_MODUL_AJAR sudah memiliki KKTP aktif
            $kktpExists = DB::table('mst_kriteria_ketuntasan')
                ->where('ID_ATP', intval($request->id_atp))
                ->where('ID_MODUL_AJAR', intval($request->id_modul_ajar))
                ->where(function ($q) {
                    $q->where('IS_DELETE', 0)->orWhereNull('IS_DELETE');
                })
                ->exists();

            if ($kktpExists) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data KKTP dengan kombinasi ID ATP ' . intval($request->id_atp) . ' dan ID Modul Ajar ' . intval($request->id_modul_ajar) . ' sudah ada.',
                ], 422);
            }

            $kktp = DB::transaction(function () use ($request) {
                $nextId = ((int) DB::table('mst_kriteria_ketuntasan')
                    ->lockForUpdate()
                    ->max('ID_KKTP')) + 1;

                return MstKriteriaKetuntasan::create([
                    'ID_KKTP' => $nextId,
                    'ID_ATP' => $request->id_atp,
                    'ID_MODUL_AJAR' => $request->id_modul_ajar,
                    'INTERVAL_NILAI' => $request->interval_nilai,
                    'DESKRIPSI_INTERVAL' => $request->deskripsi_interval,
                    'IS_DELETE' => 0,
                ]);
            });

            $kktp->load(['atp.guruMapel.mapel', 'modulAjar']);

            return response()->json([
                'status' => 'success',
                'message' => 'KKTP berhasil ditambahkan',
                'data' => $this->transformItem($kktp),
            ], 201);
        } catch (\Exception $e) {
            \Log::error('KKTP store error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function update(KktpRequest $request, $id)
    {
        $user = $request->user();
        $kktp = MstKriteriaKetuntasan::with(['atp.guruMapel', 'modulAjar'])
            ->active()
            ->where('ID_KKTP', $id)
            ->whereHas('atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            })
            ->first();

        if (! $kktp) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data KKTP tidak ditemukan atau tidak dapat diakses',
            ], 404);
        }

        try {
            $atp = $this->getOwnedAtp((int) $request->id_atp, $user->NIP_KARYAWAN);

            if (! $atp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'ATP tidak ditemukan atau bukan milik guru yang sedang login.',
                ], 403);
            }

            $modulExists = DB::table('modul_ajar')
                ->where('ID_MODUL_AJAR', $request->id_modul_ajar)
                ->exists();

            if (! $modulExists) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'ID Modul Ajar tidak ditemukan.',
                ], 422);
            }

            // Validasi apakah kombinasi ID_ATP dan ID_MODUL_AJAR sudah ada di KKTP lain (selain record ini)
            $kktpExists = DB::table('mst_kriteria_ketuntasan')
                ->where('ID_ATP', intval($request->id_atp))
                ->where('ID_MODUL_AJAR', intval($request->id_modul_ajar))
                ->where('ID_KKTP', '!=', intval($id))
                ->where(function ($q) {
                    $q->where('IS_DELETE', 0)->orWhereNull('IS_DELETE');
                })
                ->exists();

            if ($kktpExists) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data KKTP dengan kombinasi ID ATP ' . intval($request->id_atp) . ' dan ID Modul Ajar ' . intval($request->id_modul_ajar) . ' sudah dipakai KKTP lain.',
                ], 422);
            }

            $kktp->update([
                'ID_ATP' => $request->id_atp,
                'ID_MODUL_AJAR' => $request->id_modul_ajar,
                'INTERVAL_NILAI' => $request->interval_nilai,
                'DESKRIPSI_INTERVAL' => $request->deskripsi_interval,
            ]);

            $kktp->load(['atp.guruMapel.mapel', 'modulAjar']);

            return response()->json([
                'status' => 'success',
                'message' => 'KKTP berhasil diubah',
                'data' => $this->transformItem($kktp),
            ], 200);
        } catch (\Exception $e) {
            \Log::error('KKTP update error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $kktp = MstKriteriaKetuntasan::active()
            ->where('ID_KKTP', $id)
            ->whereHas('atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            })
            ->first();

        if (! $kktp) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data KKTP tidak ditemukan atau tidak dapat diakses',
            ], 404);
        }

        try {
            $kktp->update(['IS_DELETE' => 1]);

            return response()->json([
                'status' => 'success',
                'message' => 'KKTP berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            \Log::error('KKTP destroy error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'id_atp' => 'nullable|integer',
            'search' => 'nullable|string|max:100',
        ]);

        /** @var \App\Models\Karyawan $user */
        $user = $request->user();
        $search = $request->query('search');
        $idAtp = $request->filled('id_atp') ? (int) $request->query('id_atp') : null;
        $rows = $this->buildExportQuery($user, $search, $idAtp)
            ->orderBy('INTERVAL_NILAI', 'asc')
            ->get();
        $filename = 'data_kktp_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsvDownload(
            $filename,
            ['ID KKTP', 'ID ATP', 'Kode Mapel', 'Nama Mapel', 'Interval Nilai', 'Deskripsi Interval'],
            $rows->map(fn (MstKriteriaKetuntasan $kktp) => [
                $kktp->ID_KKTP,
                $kktp->ID_ATP,
                optional(optional($kktp->atp)->guruMapel)->KODE_MAPEL,
                optional(optional(optional($kktp->atp)->guruMapel)->mapel)->NAMA_MAPEL,
                $kktp->INTERVAL_NILAI,
                $kktp->DESKRIPSI_INTERVAL,
            ])->all()
        );
    }

    public function download(Request $request)
    {
        return $this->exportExcel($request);
    }

    private function buildExportQuery($user, ?string $search, ?int $idAtp)
    {
        $query = MstKriteriaKetuntasan::with(['atp.guruMapel.mapel'])
            ->active()
            ->whereHas('atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            });

        if ($idAtp !== null) {
            $query->where('ID_ATP', $idAtp);
        }

        if ($search !== null && trim($search) !== '') {
            $keyword = trim($search);
            $query->where(function ($q) use ($keyword) {
                $q->where('ID_ATP', $keyword)
                    ->orWhere('INTERVAL_NILAI', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('DESKRIPSI_INTERVAL', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('atp', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_ATP', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orWhereHas('atp.guruMapel.mapel', function ($sub) use ($keyword) {
                        $sub->where('NAMA_MAPEL', 'LIKE', '%' . $keyword . '%');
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

    private function getOwnedAtp(int $idAtp, string $nipKaryawan): ?MstArahTujuanPembelajaran
    {
        return MstArahTujuanPembelajaran::with('guruMapel.mapel')
            ->where('ID_ATP', $idAtp)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->whereHas('guruMapel', function ($q) use ($nipKaryawan) {
                $q->where('NIP_KARYAWAN', $nipKaryawan);
            })
            ->first();
    }

    private function transformItem(MstKriteriaKetuntasan $item): array
    {
        return [
            'id_kktp' => $item->ID_KKTP,
            'id_atp' => $item->ID_ATP,
            'deskripsi_atp' => optional($item->atp)->DESKRIPSI_ATP,
            'id_modul_ajar' => $item->ID_MODUL_AJAR,
            'interval_nilai' => $item->INTERVAL_NILAI,
            'deskripsi_interval' => $item->DESKRIPSI_INTERVAL,
            'id_guru_mapel' => optional($item->atp)->ID_GURU_MAPEL,
            'kode_mapel' => optional(optional($item->atp)->guruMapel)->KODE_MAPEL,
            'nama_mapel' => optional(optional(optional($item->atp)->guruMapel)->mapel)->NAMA_MAPEL,
        ];
    }
}
