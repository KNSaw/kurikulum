<?php

namespace App\Http\Controllers;

use App\Exports\TPExport;
use App\Models\Karyawan;
use App\Models\MstCapaianPembelajaran;
use App\Models\MstTujuanPembelajaran;
use App\Support\ResolvesUserContext;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TPController extends Controller
{
    use ResolvesUserContext;

    public function index(Request $request)
    {
        $request->validate([
            'id_cap_pemb' => 'nullable|integer',
            'search' => 'nullable|string|max:100',
        ]);

        $user = $request->user();
        $roles = $this->getRoles($user);

        $query = MstTujuanPembelajaran::with('capaianPembelajaran')
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            });

        if ($request->filled('id_cap_pemb')) {
            $query->where('ID_CAP_PEMB', $request->integer('id_cap_pemb'));
        }

        if ($request->filled('search')) {
            $keyword = trim((string) $request->search);
            $query->where(function ($q) use ($keyword) {
                $q->where('DESKRIPSI_TUJUAN_PEMB', 'like', '%' . $keyword . '%')
                    ->orWhereHas('capaianPembelajaran', function ($sub) use ($keyword) {
                        $sub->where('DESKRIPSI_CAP_PEMB', 'like', '%' . $keyword . '%')
                            ->orWhere('ELEMEN_CAP_PEMB', 'like', '%' . $keyword . '%');
                    });
            });
        }

        if ($user instanceof Karyawan && in_array('guru', $roles, true) && ! in_array('waka', $roles, true)) {
            $query->where(function ($q) use ($user) {
                $q->whereDoesntHave('arahTujuanPembelajaran')
                    ->orWhereHas('arahTujuanPembelajaran.guruMapel', function ($sub) use ($user) {
                        $sub->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
                    });
            });
        }

        $data = $query
            ->orderBy('ID_TUJUAN_PEMB', 'asc')
            ->get()
            ->map(function ($tp) {
                return [
                    'id_tujuan_pemb'        => $tp->ID_TUJUAN_PEMB,
                    'id_cap_pemb'           => $tp->ID_CAP_PEMB,
                    'deskripsi_tujuan_pemb' => $tp->DESKRIPSI_TUJUAN_PEMB,
                    'capaian_pembelajaran'  => $tp->capaianPembelajaran ? [
                        'id_cap_pemb' => $tp->capaianPembelajaran->ID_CAP_PEMB,
                        'deskripsi'   => $tp->capaianPembelajaran->DESKRIPSI_CAP_PEMB,
                        'elemen'      => $tp->capaianPembelajaran->ELEMEN_CAP_PEMB,
                    ] : null,
                ];
            });

        return response()->json([
            'message' => 'Data Tujuan Pembelajaran berhasil diambil.',
            'data'    => $data,
        ]);
    }

    public function search(Request $request)
    {
        $request->merge([
            'search' => $request->query('search', $request->input('search')),
        ]);

        return $this->index($request);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_cap_pemb'           => 'required|integer|exists:mst_capaian_pembelajaran,ID_CAP_PEMB',
            'deskripsi_tujuan_pemb' => 'required|string|max:254',
        ]);

        $cp = MstCapaianPembelajaran::query()
            ->where('ID_CAP_PEMB', $validated['id_cap_pemb'])
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            })
            ->first();

        if (! $cp) {
            return response()->json([
                'message' => 'Capaian Pembelajaran tidak ditemukan atau sudah dihapus.',
            ], 404);
        }

        $nextId = (MstTujuanPembelajaran::max('ID_TUJUAN_PEMB') ?? 0) + 1;

        $tp = MstTujuanPembelajaran::create([
            'ID_TUJUAN_PEMB'        => $nextId,
            'ID_CAP_PEMB'           => $validated['id_cap_pemb'],
            'DESKRIPSI_TUJUAN_PEMB' => $validated['deskripsi_tujuan_pemb'],
            'IS_DELETE'             => 0,
        ]);

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil ditambahkan.',
            'data'    => [
                'id_tujuan_pemb'        => $tp->ID_TUJUAN_PEMB,
                'id_cap_pemb'           => $tp->ID_CAP_PEMB,
                'deskripsi_tujuan_pemb' => $tp->DESKRIPSI_TUJUAN_PEMB,
            ],
        ], 201);
    }

    public function update(Request $request, int $id)
    {
        $user = $request->user();
        $tp = $this->findAccessibleTpForMutation($id, $user);

        if (! $tp) {
            return response()->json([
                'message' => 'Tujuan Pembelajaran tidak ditemukan, sudah dihapus, atau tidak dapat diakses.',
            ], 404);
        }

        $validated = $request->validate([
            'id_cap_pemb'           => 'sometimes|integer|exists:mst_capaian_pembelajaran,ID_CAP_PEMB',
            'deskripsi_tujuan_pemb' => 'sometimes|string|max:254',
        ]);

        if (isset($validated['id_cap_pemb'])) {
            $cp = MstCapaianPembelajaran::query()
                ->where('ID_CAP_PEMB', $validated['id_cap_pemb'])
                ->where(function ($q) {
                    $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
                })
                ->first();

            if (! $cp) {
                return response()->json([
                    'message' => 'Capaian Pembelajaran tidak ditemukan atau sudah dihapus.',
                ], 404);
            }

            $tp->ID_CAP_PEMB = $validated['id_cap_pemb'];
        }

        if (isset($validated['deskripsi_tujuan_pemb'])) {
            $tp->DESKRIPSI_TUJUAN_PEMB = $validated['deskripsi_tujuan_pemb'];
        }

        $tp->save();

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil diperbarui.',
            'data'    => [
                'id_tujuan_pemb'        => $tp->ID_TUJUAN_PEMB,
                'id_cap_pemb'           => $tp->ID_CAP_PEMB,
                'deskripsi_tujuan_pemb' => $tp->DESKRIPSI_TUJUAN_PEMB,
            ],
        ]);
    }

    public function destroy(int $id)
    {
        $user = request()->user();
        $tp = $this->findAccessibleTpForMutation($id, $user);

        if (! $tp) {
            return response()->json([
                'message' => 'Tujuan Pembelajaran tidak ditemukan, sudah dihapus, atau tidak dapat diakses.',
            ], 404);
        }

        $tp->IS_DELETE = 1;
        $tp->save();

        return response()->json([
            'message' => 'Tujuan Pembelajaran berhasil dihapus.',
        ]);
    }

    public function download(Request $request)
    {
        $request->validate([
            'id_cap_pemb' => 'nullable|integer',
            'search' => 'nullable|string|max:100',
        ]);

        $user = $request->user();
        $roles = $this->getRoles($user);
        $filename = 'data_tujuan_pembelajaran_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new TPExport(
                $request->input('search'),
                $request->filled('id_cap_pemb') ? (int) $request->input('id_cap_pemb') : null,
                $user instanceof Karyawan ? $user : null,
                $user instanceof Karyawan && in_array('guru', $roles, true) && ! in_array('waka', $roles, true)
            ),
            $filename
        );
    }

    private function findAccessibleTpForMutation(int $id, mixed $user): ?MstTujuanPembelajaran
    {
        $query = MstTujuanPembelajaran::query()
            ->where('ID_TUJUAN_PEMB', $id)
            ->where(function ($q) {
                $q->where('IS_DELETE', '!=', 1)->orWhereNull('IS_DELETE');
            });

        if (! $user instanceof Karyawan) {
            return $query->first();
        }

        $roles = $this->getRoles($user);

        if (in_array('waka', $roles, true)) {
            return $query->first();
        }

        if (in_array('guru', $roles, true)) {
            $query->where(function ($q) use ($user) {
                $q->whereDoesntHave('arahTujuanPembelajaran')
                    ->orWhereHas('arahTujuanPembelajaran.guruMapel', function ($sub) use ($user) {
                        $sub->where('NIP_KARYAWAN', $user->NIP_KARYAWAN);
                    });
            });
        }

        return $query->first();
    }
}
