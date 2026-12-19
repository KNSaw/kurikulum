<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MstSiswa;
use App\Models\Karyawan;
use App\Support\ResolvesUserContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleManagementController extends Controller
{
    use ResolvesUserContext;

    private const ALLOWED_ROLES = [
        'karyawan' => ['admin', 'waka', 'guru', 'wali_kelas', 'kepsek', 'koordinator_pkl', 'karyawan'],
        'siswa' => ['siswa', 'ortu'],
    ];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'user_type' => 'required|in:karyawan,siswa',
            'search' => 'nullable|string',
        ]);

        $userType = $validated['user_type'];
        $search = trim((string) ($validated['search'] ?? ''));

        if ($userType === 'karyawan') {
            $query = Karyawan::query()
                ->where(function ($query) {
                    $query->whereNull('IS_DELETE')
                        ->orWhere('IS_DELETE', 0);
                });

            if ($search !== '') {
                $query->where(function ($query) use ($search) {
                    $query->where('NIP_KARYAWAN', 'like', "%{$search}%")
                        ->orWhere('NAMA_KARYAWAN', 'like', "%{$search}%")
                        ->orWhere('EMAIL_KARYAWAN', 'like', "%{$search}%");
                });
            }

            $items = $query->orderBy('NAMA_KARYAWAN')->limit(100)->get();

            return response()->json([
                'data' => $items->map(fn (Karyawan $item) => $this->formatKaryawan($item))->values(),
                'meta' => [
                    'user_type' => 'karyawan',
                    'allowed_roles' => self::ALLOWED_ROLES['karyawan'],
                    'manual_assignment_supported' => true,
                ],
            ]);
        }

        $query = MstSiswa::query()
            ->where(function ($query) {
                $query->whereNull('IS_DELETE')
                    ->orWhere('IS_DELETE', 0);
            });

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('ID_SISWA_TETAP', 'like', "%{$search}%")
                    ->orWhere('NISN_SISWA', 'like', "%{$search}%")
                    ->orWhere('NAMA_SISWA_TETAP', 'like', "%{$search}%")
                    ->orWhere('NAMA_ORTU_SISWA', 'like', "%{$search}%");
            });
        }

        $items = $query->orderBy('NAMA_SISWA_TETAP')->limit(100)->get();

        return response()->json([
            'data' => $items->map(fn (MstSiswa $item) => $this->formatSiswa($item))->values(),
            'meta' => [
                'user_type' => 'siswa',
                'allowed_roles' => self::ALLOWED_ROLES['siswa'],
                'manual_assignment_supported' => false,
            ],
        ]);
    }

    public function show(string $userType, string $userKey)
    {
        $this->validateUserType($userType);

        $user = $this->findTargetUser($userType, $userKey);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'data' => $userType === 'karyawan'
                ? $this->formatKaryawan($user)
                : $this->formatSiswa($user),
            'meta' => [
                'allowed_roles' => self::ALLOWED_ROLES[$userType],
                'manual_assignment_supported' => $userType === 'karyawan',
            ],
        ]);
    }

    public function update(Request $request, string $userType, string $userKey)
    {
        $this->validateUserType($userType);

        $user = $this->findTargetUser($userType, $userKey);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'roles' => 'required|array|min:1',
            'roles.*' => 'required|string',
        ]);

        $roles = array_values(array_unique($validated['roles']));

        foreach ($roles as $role) {
            if (!in_array($role, self::ALLOWED_ROLES[$userType], true)) {
                return response()->json([
                    'message' => "Role {$role} tidak valid untuk user type {$userType}",
                ], 422);
            }
        }

        if ($userType === 'siswa') {
            return response()->json([
                'message' => 'Role siswa mengikuti identitas default akun dan tidak memiliki assignment manual terpisah pada database final.',
                'data' => $this->formatSiswa($this->findTargetUser($userType, $userKey)),
                'meta' => [
                    'manual_assignment_supported' => false,
                    'requested_roles' => $roles,
                ],
            ], 409);
        }

        $this->syncKaryawanRoles($user, $roles);

        return response()->json([
            'message' => 'Role user berhasil diperbarui',
            'data' => $userType === 'karyawan'
                ? $this->formatKaryawan($this->findTargetUser($userType, $userKey))
                : $this->formatSiswa($this->findTargetUser($userType, $userKey)),
            'meta' => [
                'manual_assignment_supported' => true,
                'requested_roles' => $roles,
            ],
        ]);
    }

    public function roleOptions()
    {
        return response()->json([
            'data' => self::ALLOWED_ROLES,
            'meta' => [
                'manual_assignment_supported' => [
                    'karyawan' => true,
                    'siswa' => false,
                ],
            ],
        ]);
    }

    private function validateUserType(string $userType): void
    {
        abort_unless(in_array($userType, ['karyawan', 'siswa'], true), 404);
    }

    private function findTargetUser(string $userType, string $userKey): Karyawan|MstSiswa|null
    {
        if ($userType === 'karyawan') {
            return Karyawan::query()
                ->where('NIP_KARYAWAN', $userKey)
                ->where(function ($query) {
                    $query->whereNull('IS_DELETE')
                        ->orWhere('IS_DELETE', 0);
                })
                ->first();
        }

        return MstSiswa::query()
            ->where('ID_SISWA_TETAP', $userKey)
            ->where(function ($query) {
                $query->whereNull('IS_DELETE')
                    ->orWhere('IS_DELETE', 0);
            })
            ->first();
    }

    private function formatKaryawan(Karyawan $item): array
    {
        $assignedRoles = $this->getAssignedRolesByUser('karyawan', (string) $item->NIP_KARYAWAN);

        return [
            'user_type' => 'karyawan',
            'user_key' => (string) $item->NIP_KARYAWAN,
            'nama' => $item->NAMA_KARYAWAN,
            'email' => $item->EMAIL_KARYAWAN,
            'jabatan_fungsional' => $item->JABATAN_FUNGSIONAL,
            'assigned_roles' => $assignedRoles,
            'role_source' => empty($assignedRoles) ? 'jabatan_fungsional' : 'manual_assignment',
            'effective_roles' => $this->resolveAvailableRolesForKaryawan($item),
            'effective_role' => $this->resolveEffectiveRoleForKaryawan($item),
        ];
    }

    private function formatSiswa(MstSiswa $item): array
    {
        $assignedRoles = $this->getAssignedRolesByUser('siswa', (string) $item->ID_SISWA_TETAP);

        return [
            'user_type' => 'siswa',
            'user_key' => (string) $item->ID_SISWA_TETAP,
            'nama' => $item->NAMA_SISWA_TETAP,
            'nisn' => $item->NISN_SISWA,
            'nama_ortu' => $item->NAMA_ORTU_SISWA,
            'assigned_roles' => $assignedRoles,
            'role_source' => empty($assignedRoles) ? 'default_siswa_identity' : 'manual_assignment',
            'effective_roles' => $this->resolveAvailableRolesForSiswa($item),
        ];
    }

    private function syncKaryawanRoles(Karyawan $user, array $roles): void
    {
        $normalizedRoles = array_values(array_unique($roles));

        DB::transaction(function () use ($user, $normalizedRoles) {
            $roleToJabatan = [];

            foreach ($normalizedRoles as $role) {
                $roleToJabatan[$role] = $this->findOrCreateJabatanReference($role);
            }

            $activeRows = DB::table('tr_jabatan as tj')
                ->join('ref_jabatan_str as rjs', 'rjs.ID_JABATAN', '=', 'tj.ID_JABATAN')
                ->where('tj.NIP_KARYAWAN', $user->NIP_KARYAWAN)
                ->where(function ($query) {
                    $query->whereNull('tj.TGL_SELESAI_JABATAN')
                        ->orWhere('tj.TGL_SELESAI_JABATAN', '>=', now());
                })
                ->orderBy('tj.ID_TR_JABATAN')
                ->get([
                    'tj.ID_TR_JABATAN',
                    'tj.ID_JABATAN',
                    'rjs.DESKRIPSI_JABATAN',
                ]);

            $activeByRole = [];
            foreach ($activeRows as $row) {
                $mappedRole = $this->mapRoleFromJabatanDescription((string) $row->DESKRIPSI_JABATAN);
                if ($mappedRole !== null && !isset($activeByRole[$mappedRole])) {
                    $activeByRole[$mappedRole] = $row;
                }
            }

            foreach ($activeByRole as $role => $row) {
                if (!in_array($role, $normalizedRoles, true)) {
                    DB::table('tr_jabatan')
                        ->where('ID_TR_JABATAN', $row->ID_TR_JABATAN)
                        ->update([
                            'TGL_SELESAI_JABATAN' => now(),
                        ]);
                }
            }

            foreach ($normalizedRoles as $role) {
                if (isset($activeByRole[$role])) {
                    continue;
                }

                $nextId = (DB::table('tr_jabatan')->max('ID_TR_JABATAN') ?? 0) + 1;

                DB::table('tr_jabatan')->insert([
                    'ID_TR_JABATAN' => $nextId,
                    'ID_JABATAN' => $roleToJabatan[$role],
                    'NIP_KARYAWAN' => $user->NIP_KARYAWAN,
                    'TGL_MULAI_JABATAN' => now(),
                    'TGL_SELESAI_JABATAN' => null,
                    'NO_SK_JABATAN' => 'RBAC-' . now()->format('YmdHis'),
                ]);
            }
        });
    }

    private function findOrCreateJabatanReference(string $role): int
    {
        $description = $this->resolveJabatanDescriptionForRole($role);

        $existing = DB::table('ref_jabatan_str')
            ->whereRaw('LOWER(DESKRIPSI_JABATAN) = ?', [strtolower($description)])
            ->value('ID_JABATAN');

        if ($existing !== null) {
            return (int) $existing;
        }

        $nextId = (DB::table('ref_jabatan_str')->max('ID_JABATAN') ?? 0) + 1;

        DB::table('ref_jabatan_str')->insert([
            'ID_JABATAN' => $nextId,
            'DESKRIPSI_JABATAN' => $description,
            'IS_VALID_JABATAN' => 1,
        ]);

        return $nextId;
    }

    private function resolveJabatanDescriptionForRole(string $role): string
    {
        return match ($role) {
            'admin' => 'Admin',
            'waka' => 'Waka',
            'guru' => 'Guru',
            'wali_kelas' => 'Wali Kelas',
            'kepsek' => 'Kepala Sekolah',
            'koordinator_pkl' => 'Koordinator PKL',
            default => 'Karyawan',
        };
    }
}
