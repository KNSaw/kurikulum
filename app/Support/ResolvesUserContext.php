<?php

namespace App\Support;

use App\Models\MstSiswa;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;

trait ResolvesUserContext
{
    private const ROLE_PRIORITY = [
        'admin',
        'waka',
        'kepsek',
        'wali_kelas',
        'koordinator_pkl',
        'guru',
        'karyawan',
        'ortu',
        'siswa',
    ];

    private function getUsername($user): string
    {
        if ($user instanceof Karyawan) {
            return $user->EMAIL_KARYAWAN ?: (string) $user->NIP_KARYAWAN;
        }

        if ($user instanceof MstSiswa) {
            return $user->NISN_SISWA ?: (string) $user->ID_SISWA_TETAP;
        }

        return 'unknown';
    }

    private function normalizeLogUsername(string $username): string
    {
        return mb_substr($username, 0, 25);
    }

    private function normalizeAccessLogRole(string $role): string
    {
        return mb_substr($role, 0, 10);
    }

    private function normalizeActivityRole(string $role): string
    {
        return mb_substr($role, 0, 100);
    }

    private function getRole($user): string
    {
        return $this->pickHighestPriorityRole($this->getRoles($user));
    }

    private function getRoles($user): array
    {
        if ($user instanceof Karyawan) {
            return $this->resolveAvailableRolesForKaryawan($user);
        }

        $tokenRoles = $this->getRolesFromToken($user);

        if (!empty($tokenRoles)) {
            return $tokenRoles;
        }

        if ($user instanceof MstSiswa) {
            return $this->resolveAvailableRolesForSiswa($user);
        }

        return ['unknown'];
    }

    private function getRolesFromToken($user): array
    {
        $token = method_exists($user, 'currentAccessToken') ? $user->currentAccessToken() : null;

        if (!$token) {
            return [];
        }

        $roles = [];

        foreach (self::ROLE_PRIORITY as $role) {
            if ($token->can('role:' . $role)) {
                $roles[] = $role;
            }
        }

        return $roles;
    }

    private function getAssignedRolesByUser(string $userType, string $userKey): array
    {
        if ($userType === 'karyawan') {
            return DB::table('tr_jabatan as tj')
                ->join('ref_jabatan_str as rjs', 'rjs.ID_JABATAN', '=', 'tj.ID_JABATAN')
                ->where('tj.NIP_KARYAWAN', $userKey)
                ->where(function ($query) {
                    $query->whereNull('tj.TGL_SELESAI_JABATAN')
                        ->orWhere('tj.TGL_SELESAI_JABATAN', '>=', now());
                })
                ->orderBy('tj.TGL_MULAI_JABATAN')
                ->get(['rjs.DESKRIPSI_JABATAN'])
                ->map(fn ($item) => $this->mapRoleFromJabatanDescription((string) $item->DESKRIPSI_JABATAN))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        return [];
    }

    private function resolveEffectiveRoleForKaryawan(Karyawan $user): string
    {
        $assignedRoles = $this->getAssignedRolesByUser('karyawan', (string) $user->NIP_KARYAWAN);

        if (!empty($assignedRoles)) {
            return $this->pickHighestPriorityRole($assignedRoles);
        }

        return $this->pickHighestPriorityRole($this->resolveAvailableRolesForKaryawan($user));
    }

    private function resolveAvailableRolesForKaryawan(Karyawan $user): array
    {
        $assignedRoles = $this->getAssignedRolesByUser('karyawan', (string) $user->NIP_KARYAWAN);

        if (!empty($assignedRoles)) {
            return array_values(array_unique($assignedRoles));
        }

        return $this->inferRolesFromJabatan($user);
    }

    private function resolveAvailableRolesForSiswa(MstSiswa $user): array
    {
        $assignedRoles = $this->getAssignedRolesByUser('siswa', (string) $user->ID_SISWA_TETAP);

        if (!empty($assignedRoles)) {
            return array_values(array_unique($assignedRoles));
        }

        $roles = ['siswa'];

        if ($this->hasParentIdentity($user)) {
            $roles[] = 'ortu';
        }

        return $roles;
    }

    private function resolveDefaultSiswaRole(MstSiswa $user): string
    {
        $roles = $this->resolveAvailableRolesForSiswa($user);

        return in_array('siswa', $roles, true) ? 'siswa' : $this->pickHighestPriorityRole($roles);
    }

    private function hasRoleAssignment(string $userType, string $userKey, string $role): bool
    {
        return in_array($role, $this->getAssignedRolesByUser($userType, $userKey), true);
    }

    private function hasParentIdentity(MstSiswa $user): bool
    {
        return filled($user->NAMA_ORTU_SISWA) || filled($user->NIK_ORTU_SISWA);
    }

    private function pickHighestPriorityRole(array $roles): string
    {
        foreach (self::ROLE_PRIORITY as $role) {
            if (in_array($role, $roles, true)) {
                return $role;
            }
        }

        return $roles[0] ?? 'unknown';
    }

    private function inferRoleFromJabatan(Karyawan $user): string
    {
        return $this->pickHighestPriorityRole($this->inferRolesFromJabatan($user));
    }

    private function inferRolesFromJabatan(Karyawan $user): array
    {
        $jabatan = strtolower(trim((string) ($user->JABATAN_FUNGSIONAL ?? '')));
        $jabatanNormalized = str_replace(['.', '-', '_'], ' ', $jabatan);
        $roles = [];

        if (str_contains($jabatanNormalized, 'admin')) {
            $roles[] = 'admin';
        }

        if (str_contains($jabatanNormalized, 'Kepala Sekolah') || str_contains($jabatanNormalized, 'kepsek')) {
            $roles[] = 'kepsek';
        }

        if (str_contains($jabatanNormalized, 'waka') || str_contains($jabatanNormalized, 'wakasek')) {
            $roles[] = 'waka';
        }

        if (
            str_contains($jabatanNormalized, 'wali kelas')
            || str_contains($jabatanNormalized, 'walikelas')
            || str_contains($jabatanNormalized, 'walas')
        ) {
            $roles[] = 'wali_kelas';
        }

        if (
            str_contains($jabatanNormalized, 'koordinator pkl')
            || str_contains($jabatanNormalized, 'kordinator pkl')
            || str_contains($jabatanNormalized, 'koord pkl')
            || str_contains($jabatanNormalized, 'koor pkl')
            || (
                (str_contains($jabatanNormalized, 'koordinator') || str_contains($jabatanNormalized, 'kordinator') || str_contains($jabatanNormalized, 'koord'))
                && (str_contains($jabatanNormalized, 'pkl') || str_contains($jabatanNormalized, 'prakerin'))
            )
        ) {
            $roles[] = 'koordinator_pkl';
        }

        if (str_contains($jabatanNormalized, 'guru')) {
            $roles[] = 'guru';
        }

        if (empty($roles)) {
            $roles[] = 'karyawan';
        } elseif (!in_array('karyawan', $roles, true)) {
            $roles[] = 'karyawan';
        }

        return array_values(array_unique($roles));
    }

    private function mapRoleFromJabatanDescription(string $description): ?string
    {
        $jabatan = strtolower(trim($description));
        $jabatanNormalized = str_replace(['.', '-', '_'], ' ', $jabatan);

        if ($jabatan === '') {
            return null;
        }

        if (str_contains($jabatanNormalized, 'admin')) {
            return 'admin';
        }

        if (str_contains($jabatanNormalized, 'kepala sekolah') || str_contains($jabatanNormalized, 'kepsek')) {
            return 'kepsek';
        }

        if (str_contains($jabatanNormalized, 'waka') || str_contains($jabatanNormalized, 'wakasek')) {
            return 'waka';
        }

        if (
            str_contains($jabatanNormalized, 'wali kelas')
            || str_contains($jabatanNormalized, 'walikelas')
            || str_contains($jabatanNormalized, 'walas')
        ) {
            return 'wali_kelas';
        }

        if (
            str_contains($jabatanNormalized, 'koordinator pkl')
            || str_contains($jabatanNormalized, 'kordinator pkl')
            || str_contains($jabatanNormalized, 'koord pkl')
            || str_contains($jabatanNormalized, 'koor pkl')
            || (
                (str_contains($jabatanNormalized, 'koordinator') || str_contains($jabatanNormalized, 'kordinator') || str_contains($jabatanNormalized, 'koord'))
                && (str_contains($jabatanNormalized, 'pkl') || str_contains($jabatanNormalized, 'prakerin'))
            )
        ) {
            return 'koordinator_pkl';
        }

        if (str_contains($jabatanNormalized, 'guru')) {
            return 'guru';
        }

        if (str_contains($jabatanNormalized, 'karyawan') || str_contains($jabatanNormalized, 'staff') || str_contains($jabatanNormalized, 'staf')) {
            return 'karyawan';
        }

        return null;
    }
}
