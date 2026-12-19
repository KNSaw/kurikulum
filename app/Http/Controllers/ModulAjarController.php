<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\ModulAjar;
use App\Models\MstKriteriaKetuntasan;
use App\Http\Requests\ModulAjarRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ModulAjarController extends Controller
{
    public function index(Request $request)
    {
        try {
            $request->validate([
                'id_kktp' => 'nullable|integer',
                'search' => 'nullable|string|max:100',
            ]);

            /** @var Karyawan $user */
            $user = $request->user();

            $query = ModulAjar::with(['kriteriaKetuntasan.atp.guruMapel.mapel'])
                ->whereHas('kriteriaKetuntasan.atp.guruMapel', function ($q) use ($user) {
                    $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
                });

            if ($request->filled('id_kktp')) {
                $query->where('ID_KKTP', $request->id_kktp);
            }

            if ($request->filled('search')) {
                $search = trim((string) $request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('KEGIATAN_AWAL', 'LIKE', '%' . $search . '%')
                        ->orWhere('KEGIATAN_INTI', 'LIKE', '%' . $search . '%')
                        ->orWhere('KEGIATAN_PENUTUP', 'LIKE', '%' . $search . '%')
                        ->orWhere('ID_KKTP', $search)
                        ->orWhereHas('kriteriaKetuntasan', function ($sub) use ($search) {
                            $sub->where('INTERVAL_NILAI', 'LIKE', '%' . $search . '%')
                                ->orWhere('DESKRIPSI_INTERVAL', 'LIKE', '%' . $search . '%');
                        })
                        ->orWhereHas('kriteriaKetuntasan.atp.guruMapel.mapel', function ($sub) use ($search) {
                            $sub->where('NAMA_MAPEL', 'LIKE', '%' . $search . '%');
                        });
                });
            }

            $modul = $query->orderByDesc('ID_MODUL_AJAR')->get();

            return response()->json([
                'status' => 'success',
                'message' => 'Data modul ajar berhasil diambil',
                'data' => $modul->map(fn (ModulAjar $item) => $this->transformItem($item))->values(),
            ], 200);
        } catch (\Exception $e) {
            \Log::error('ModulAjar index error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function store(ModulAjarRequest $request)
    {
        try {
            /** @var Karyawan $user */
            $user = $request->user();
            $kktp = $this->getOwnedKktp((int) $request->id_kktp, $user->NIP_KARYAWAN);

            if (! $kktp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'KKTP tidak ditemukan atau bukan milik guru yang sedang login.',
                ], 403);
            }

            $modul = DB::transaction(function () use ($request) {
                $nextId = ((int) DB::table('modul_ajar')
                    ->lockForUpdate()
                    ->max('ID_MODUL_AJAR')) + 1;

                return ModulAjar::create([
                    'ID_MODUL_AJAR' => $nextId,
                    'ID_KKTP' => $request->id_kktp,
                    'KEGIATAN_AWAL' => $request->kegiatan_awal,
                    'KEGIATAN_INTI' => $request->kegiatan_inti,
                    'KEGIATAN_PENUTUP' => $request->kegiatan_penutup,
                    'LAMPIRAN_MODUL' => $request->lampiran_modul,
                ]);
            });

            $modul->load(['kriteriaKetuntasan.atp.guruMapel.mapel']);

            return response()->json([
                'status' => 'success',
                'message' => 'Modul ajar berhasil ditambahkan',
                'data' => $this->transformItem($modul),
            ], 201);
        } catch (\Exception $e) {
            \Log::error('ModulAjar store error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function update(ModulAjarRequest $request, int $id)
    {
        /** @var Karyawan $user */
        $user = $request->user();
        $modul = ModulAjar::with(['kriteriaKetuntasan.atp.guruMapel.mapel'])
            ->where('ID_MODUL_AJAR', $id)
            ->whereHas('kriteriaKetuntasan.atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            })
            ->first();
        
        if (! $modul) {
            return response()->json(['status' => 'error', 'message' => 'Data modul ajar tidak ditemukan atau tidak dapat diakses'], 404);
        }

        try {
            $kktp = $this->getOwnedKktp((int) $request->id_kktp, $user->NIP_KARYAWAN);

            if (! $kktp) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'KKTP tidak ditemukan atau bukan milik guru yang sedang login.',
                ], 403);
            }

            $modul->update([
                'ID_KKTP' => $request->id_kktp,
                'KEGIATAN_AWAL' => $request->kegiatan_awal,
                'KEGIATAN_INTI' => $request->kegiatan_inti,
                'KEGIATAN_PENUTUP' => $request->kegiatan_penutup,
                'LAMPIRAN_MODUL' => $request->lampiran_modul,
            ]);

            $modul->load(['kriteriaKetuntasan.atp.guruMapel.mapel']);

            return response()->json([
                'status' => 'success',
                'message' => 'Modul ajar berhasil diubah',
                'data' => $this->transformItem($modul),
            ], 200);
        } catch (\Exception $e) {
            \Log::error('ModulAjar update error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, int $id)
    {
        /** @var Karyawan $user */
        $user = $request->user();
        $modul = ModulAjar::where('ID_MODUL_AJAR', $id)
            ->whereHas('kriteriaKetuntasan.atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            })
            ->first();
        
        if (! $modul) {
            return response()->json(['status' => 'error', 'message' => 'Data modul ajar tidak ditemukan atau tidak dapat diakses'], 404);
        }

        try {
            $modul->delete();

            return response()->json(['status' => 'success', 'message' => 'Modul ajar berhasil dihapus'], 200);
        } catch (QueryException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Modul ajar tidak dapat dihapus karena masih digunakan pada data lain.',
            ], 422);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        $request->validate([
            'id_kktp' => 'nullable|integer',
            'search' => 'nullable|string|max:100',
        ]);

        /** @var Karyawan $user */
        $user = $request->user();
        $search = $request->query('search');
        $idKktp = $request->filled('id_kktp') ? (int) $request->query('id_kktp') : null;
        $rows = $this->buildExportQuery($user, $search, $idKktp)
            ->orderByDesc('ID_MODUL_AJAR')
            ->get();
        $filename = 'data_modul_ajar_' . now()->format('Ymd_His') . '.csv';

        return $this->streamCsvDownload(
            $filename,
            [
                'ID Modul Ajar',
                'ID KKTP',
                'ID ATP',
                'Kode Mapel',
                'Nama Mapel',
                'Kegiatan Awal',
                'Kegiatan Inti',
                'Kegiatan Penutup',
                'Lampiran Modul',
            ],
            $rows->map(fn (ModulAjar $modul) => [
                $modul->ID_MODUL_AJAR,
                $modul->ID_KKTP,
                optional($modul->kriteriaKetuntasan)->ID_ATP,
                optional(optional(optional($modul->kriteriaKetuntasan)->atp)->guruMapel)->KODE_MAPEL,
                optional(optional(optional(optional($modul->kriteriaKetuntasan)->atp)->guruMapel)->mapel)->NAMA_MAPEL,
                $modul->KEGIATAN_AWAL,
                $modul->KEGIATAN_INTI,
                $modul->KEGIATAN_PENUTUP,
                $modul->LAMPIRAN_MODUL,
            ])->all()
        );
    }

    public function download(Request $request)
    {
        return $this->exportExcel($request);
    }

    private function buildExportQuery(Karyawan $user, ?string $search, ?int $idKktp)
    {
        $query = ModulAjar::with(['kriteriaKetuntasan.atp.guruMapel.mapel'])
            ->whereHas('kriteriaKetuntasan.atp.guruMapel', function ($q) use ($user) {
                $q->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
            });

        if ($idKktp !== null) {
            $query->where('ID_KKTP', $idKktp);
        }

        if ($search !== null && trim($search) !== '') {
            $keyword = trim($search);
            $query->where(function ($q) use ($keyword) {
                $q->where('KEGIATAN_INTI', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('KEGIATAN_AWAL', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('KEGIATAN_PENUTUP', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('kriteriaKetuntasan', function ($sub) use ($keyword) {
                        $sub->where('INTERVAL_NILAI', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('DESKRIPSI_INTERVAL', 'LIKE', '%' . $keyword . '%');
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

    private function getOwnedKktp(int $idKktp, string $nipKaryawan): ?MstKriteriaKetuntasan
    {
        return MstKriteriaKetuntasan::with(['atp.guruMapel.mapel'])
            ->active()
            ->where('ID_KKTP', $idKktp)
            ->whereHas('atp.guruMapel', function ($q) use ($nipKaryawan) {
                $q->where('NIP_KARYAWAN', $nipKaryawan);
            })
            ->first();
    }

    private function transformItem(ModulAjar $item): array
    {
        return [
            'id_modul_ajar' => $item->ID_MODUL_AJAR,
            'id_kktp' => $item->ID_KKTP,
            'id_atp' => optional($item->kriteriaKetuntasan)->ID_ATP,
            'deskripsi_atp' => optional(optional($item->kriteriaKetuntasan)->atp)->DESKRIPSI_ATP,
            'kode_mapel' => optional(optional(optional($item->kriteriaKetuntasan)->atp)->guruMapel)->KODE_MAPEL,
            'nama_mapel' => optional(optional(optional(optional($item->kriteriaKetuntasan)->atp)->guruMapel)->mapel)->NAMA_MAPEL,
            'interval_nilai' => optional($item->kriteriaKetuntasan)->INTERVAL_NILAI,
            'deskripsi_interval' => optional($item->kriteriaKetuntasan)->DESKRIPSI_INTERVAL,
            'kegiatan_awal' => $item->KEGIATAN_AWAL,
            'kegiatan_inti' => $item->KEGIATAN_INTI,
            'kegiatan_penutup' => $item->KEGIATAN_PENUTUP,
            'lampiran_modul' => $item->LAMPIRAN_MODUL,
        ];
    }
}
