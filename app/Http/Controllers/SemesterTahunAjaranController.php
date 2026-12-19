<?php

namespace App\Http\Controllers;

use App\Models\RefTa;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SemesterTahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'is_current' => 'nullable|boolean',
        ]);

        $query = RefTa::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('TA', 'like', "%{$search}%")
                    ->orWhere('SEMESTER', 'like', "%{$search}%");
            });
        }

        if ($request->filled('is_current')) {
            $query->where('IS_CURRENT', (int) $request->boolean('is_current'));
        }

        $data = $query->orderByDesc('IS_CURRENT')
            ->orderByDesc('KODE_TA')
            ->get()
            ->map(fn (RefTa $item) => $this->transformItem($item))
            ->values();

        return response()->json([
            'message' => 'Data semester dan tahun ajaran berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ta' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', 'string', Rule::in(['Ganjil', 'Genap', '1', '2', 'ganjil', 'genap'])],
            'is_current' => 'nullable|boolean',
        ]);

        $semester = $this->normalizeSemester($validated['semester']);

        $exists = RefTa::where('TA', $validated['ta'])
            ->where('SEMESTER', $semester)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Semester dan tahun ajaran tersebut sudah terdaftar.',
            ], 422);
        }

        $isCurrent = (bool) ($validated['is_current'] ?? false);

        $item = DB::transaction(function () use ($validated, $semester, $isCurrent) {
            if ($isCurrent) {
                RefTa::query()->update(['IS_CURRENT' => 0]);
            }

            $nextId = (RefTa::max('KODE_TA') ?? 0) + 1;

            return RefTa::create([
                'KODE_TA' => $nextId,
                'TA' => $validated['ta'],
                'SEMESTER' => $semester,
                'IS_CURRENT' => $isCurrent ? 1 : 0,
            ]);
        });

        return response()->json([
            'message' => 'Semester dan tahun ajaran berhasil ditambahkan.',
            'data' => $this->transformItem($item),
        ], 201);
    }

    public function setAktif(string $id)
    {
        $normalizedId = (int) preg_replace('/\D+/', '', $id);

        if ($normalizedId <= 0) {
            return response()->json([
                'message' => 'ID semester dan tahun ajaran tidak valid.',
            ], 422);
        }

        $item = RefTa::find($normalizedId);

        if (! $item) {
            return response()->json([
                'message' => 'Data semester dan tahun ajaran tidak ditemukan.',
            ], 404);
        }

        DB::transaction(function () use ($item) {
            RefTa::query()->update(['IS_CURRENT' => 0]);
            $item->IS_CURRENT = 1;
            $item->save();
        });

        return response()->json([
            'message' => 'Semester dan tahun ajaran aktif berhasil diperbarui.',
            'data' => $this->transformItem($item->fresh()),
        ]);
    }

    public function destroy(int $id)
    {
        $item = RefTa::find($id);

        if (! $item) {
            return response()->json([
                'message' => 'Data semester dan tahun ajaran tidak ditemukan.',
            ], 404);
        }

        if ((int) $item->IS_CURRENT === 1) {
            return response()->json([
                'message' => 'Data yang sedang aktif tidak dapat dihapus.',
            ], 422);
        }

        try {
            $item->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Data semester dan tahun ajaran tidak dapat dihapus karena masih digunakan pada data lain.',
            ], 422);
        }

        return response()->json([
            'message' => 'Semester dan tahun ajaran berhasil dihapus.',
        ]);
    }

    private function normalizeSemester(string $semester): string
    {
        $semester = strtolower(trim($semester));

        return match ($semester) {
            '1', 'ganjil' => 'Ganjil',
            '2', 'genap' => 'Genap',
            default => ucfirst($semester),
        };
    }

    private function transformItem(RefTa $item): array
    {
        return [
            'kode_ta' => $item->KODE_TA,
            'tahun_ajaran' => $item->TA,
            'semester' => $item->SEMESTER,
            'is_current' => (bool) $item->IS_CURRENT,
            'status' => (int) $item->IS_CURRENT === 1 ? 'Aktif' : 'Tidak Aktif',
        ];
    }
}
