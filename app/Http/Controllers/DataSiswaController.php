<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MstKelas;
use App\Models\MstSiswa;
use App\Models\SiswaKelas;
use App\Models\DtNilai;
use App\Models\PresensiSiswa;
use App\Models\TrRapor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataSiswaController extends Controller
{
    // mengambil daftar siswa untuk tabel data siswa
    // mendukung filter kelas, tahun ajaran, dan pencarian nisn / nama
    public function index(Request $request)
    {
        $request->validate([
            'id_kelas' => 'nullable|integer',
            'kode_ta' => 'nullable|exists:ref_ta,KODE_TA',
            'search' => 'nullable|string',
        ]);

        $query = SiswaKelas::with(['siswa', 'kelas']);

        if ($request->filled('id_kelas')) {
            $query->where('ID_KELAS', $request->id_kelas);
        }

        if ($request->filled('kode_ta')) {
            $query->where('KODE_TA', $request->kode_ta);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                  ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        $items = $query->orderByDesc('ID_SISWA_KELAS')->get();

        $data = $items->map(function ($item) {
            return [
                'id_siswa_kelas' => $item->ID_SISWA_KELAS,
                'id_siswa_tetap' => $item->ID_SISWA_TETAP,
                'nisn' => optional($item->siswa)->NISN_SISWA,
                'nama' => optional($item->siswa)->NAMA_SISWA_TETAP,
                'jk' => optional($item->siswa)->GENDER_SISWA,
                'id_kelas' => $item->ID_KELAS,
                'kelas' => optional($item->kelas)->KODE_KELAS,
                'kode_ta' => $item->KODE_TA,
                'status' => 'Aktif',
            ];
        })->values();

        $summary = [
            'total_siswa' => $data->count(),
            'laki_laki' => $data->where('jk', 'L')->count(),
            'perempuan' => $data->where('jk', 'P')->count(),
            'sisa_kuota' => 0,
        ];

        return response()->json([
            'message' => 'Data siswa berhasil diambil',
            'data' => $data,
            'summary' => $summary,
        ]);
    }

    // menampilkan detail satu siswa_kelas
    public function show(int $id)
    {
        $item = SiswaKelas::with(['siswa', 'kelas'])->findOrFail($id);

        return response()->json([
            'message' => 'Detail siswa berhasil diambil',
            'data' => [
                'id_siswa_kelas' => $item->ID_SISWA_KELAS,
                'id_siswa_tetap' => $item->ID_SISWA_TETAP,
                'nisn' => optional($item->siswa)->NISN_SISWA,
                'nama' => optional($item->siswa)->NAMA_SISWA_TETAP,
                'jk' => optional($item->siswa)->GENDER_SISWA,
                'id_kelas' => $item->ID_KELAS,
                'kelas' => optional($item->kelas)->KODE_KELAS,
                'kode_ta' => $item->KODE_TA,
                'status' => 'Aktif',
            ],
        ]);
    }

    // menambahkan penempatan siswa ke kelas
    public function store(Request $request)
{
    $request->validate([
        'id_siswa_tetap' => 'nullable|integer',
        'nama' => 'nullable|string|max:255',
        'nisn' => 'nullable|string|max:50',
        'jk' => 'nullable|in:L,P',
        'id_kelas' => 'required|integer',
        'kode_ta' => 'required|integer',
    ]);

    if (!$request->filled('id_siswa_tetap') && !$request->filled('nama')) {
        return response()->json([
            'message' => 'ID siswa atau nama siswa wajib diisi',
        ], 422);
    }

    DB::beginTransaction();

    try {
        if ($request->filled('id_siswa_tetap')) {
            $siswa = MstSiswa::where('ID_SISWA_TETAP', $request->id_siswa_tetap)->first();

            if (!$siswa) {
                return response()->json([
                    'message' => 'Data siswa tidak ditemukan',
                ], 404);
            }

            $idSiswaTetap = $siswa->ID_SISWA_TETAP;
        } else {
            $siswa = MstSiswa::where('NAMA_SISWA_TETAP', $request->nama)->first();

            if ($siswa) {
                $idSiswaTetap = $siswa->ID_SISWA_TETAP;
            } else {
                $lastSiswaId = MstSiswa::max('ID_SISWA_TETAP') ?? 0;
                $newSiswaId = $lastSiswaId + 1;

                MstSiswa::create([
                    'ID_SISWA_TETAP' => $newSiswaId,
                    'NAMA_SISWA_TETAP' => $request->nama,
                    'NISN_SISWA' => $request->nisn,
                    'GENDER_SISWA' => $request->jk,
                    'IS_DELETE' => 0,
                ]);

                $idSiswaTetap = $newSiswaId;
            }
        }

        $exists = SiswaKelas::where('ID_SISWA_TETAP', $idSiswaTetap)
            ->where('ID_KELAS', $request->id_kelas)
            ->where('KODE_TA', $request->kode_ta)
            ->exists();

        if ($exists) {
            DB::rollBack();

            return response()->json([
                'message' => 'Siswa sudah terdaftar pada kelas dan tahun ajaran tersebut',
            ], 422);
        }

        $lastId = SiswaKelas::max('ID_SISWA_KELAS') ?? 0;
        $newId = $lastId + 1;

        $item = SiswaKelas::create([
            'ID_SISWA_KELAS' => $newId,
            'ID_SISWA_TETAP' => $idSiswaTetap,
            'ID_KELAS' => $request->id_kelas,
            'KODE_TA' => $request->kode_ta,
        ]);

        DB::commit();

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan ke kelas',
            'data' => $item,
        ], 201);
    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }
}

    // pindah kelas siswa
    public function pindahKelas(Request $request, int $id)
    {
        $request->validate([
            'id_kelas_baru' => 'required|exists:mst_kelas,ID_KELAS',
            'kode_ta' => 'nullable|exists:ref_ta,KODE_TA',
        ]);

        $item = SiswaKelas::findOrFail($id);

        $kodeTa = $request->filled('kode_ta') ? $request->kode_ta : $item->KODE_TA;

        $exists = SiswaKelas::where('ID_SISWA_TETAP', $item->ID_SISWA_TETAP)
            ->where('ID_KELAS', $request->id_kelas_baru)
            ->where('KODE_TA', $kodeTa)
            ->where('ID_SISWA_KELAS', '!=', $item->ID_SISWA_KELAS)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Siswa sudah terdaftar di kelas tujuan pada tahun ajaran tersebut',
            ], 422);
        }

        $item->ID_KELAS = $request->id_kelas_baru;
        $item->KODE_TA = $kodeTa;
        $item->save();

        return response()->json([
            'message' => 'Kelas siswa berhasil diperbarui',
            'data' => $item,
        ]);
    }

    // menghapus data siswa dari kelas beserta data turunannya
    public function destroy(int $id)
    {
        $item = SiswaKelas::findOrFail($id);

        DB::transaction(function () use ($id, $item) {
            DtNilai::where('ID_SISWA_KELAS', $id)->delete();
            PresensiSiswa::where('ID_SISWA_KELAS', $id)->delete();
            TrRapor::where('ID_SISWA_KELAS', $id)->delete();

            $item->delete();
        });

        return response()->json([
            'message' => 'Data siswa pada kelas berhasil dihapus beserta data nilai, presensi, dan rapornya',
        ]);
    }

    // mengambil opsi kelas untuk dropdown filter frontend
    public function kelasOptions()
    {
        $data = MstKelas::where('IS_DELETE', 0)
            ->orderBy('KODE_KELAS')
            ->get()
            ->map(function ($item) {
                return [
                    'id_kelas' => $item->ID_KELAS,
                    'kode_kelas' => $item->KODE_KELAS,
                ];
            })->values();

        return response()->json([
            'message' => 'Daftar kelas berhasil diambil',
            'data' => $data,
        ]);
    }

    // mengambil opsi siswa untuk form tambah siswa
    public function siswaOptions(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string',
        ]);

        $query = MstSiswa::query()->where('IS_DELETE', 0);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('NISN_SISWA', 'like', "%{$search}%")
                  ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('NAMA_SISWA_TETAP')
            ->limit(50)
            ->get()
            ->map(function ($item) {
                return [
                    'id_siswa_tetap' => $item->ID_SISWA_TETAP,
                    'nisn' => $item->NISN_SISWA,
                    'nama' => $item->NAMA_SISWA_TETAP,
                    'jk' => $item->GENDER_SISWA,
                ];
            })->values();

        return response()->json([
            'message' => 'Daftar siswa berhasil diambil',
            'data' => $data,
        ]);
    }
}