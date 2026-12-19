<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\Karyawan;
use App\Models\MstSiswa;
use App\Support\ActivityLogWriter;
use App\Support\ResolvesUserContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    use ResolvesUserContext;

    public function __construct(
        private readonly ActivityLogWriter $activityLogWriter = new ActivityLogWriter(),
    ) {
    }

    public function registerKaryawan(Request $request)
    {
        $validated = $request->validate([
            'nip'                 => 'required|string|max:20|unique:mst_karyawan,NIP_KARYAWAN',
            'nama'                => 'required|string|max:50',
            'email'               => 'required|email|max:100|unique:mst_karyawan,EMAIL_KARYAWAN',
            'password'            => 'required|string|min:6|confirmed',
            'jabatan_fungsional'  => 'nullable|string|max:100',
        ]);

        $karyawan = Karyawan::create([
            'NIP_KARYAWAN'       => $validated['nip'],
            'NAMA_KARYAWAN'      => $validated['nama'],
            'EMAIL_KARYAWAN'     => strtolower(trim($validated['email'])),
            'PASSWORD_KARYAWAN'  => Hash::make($validated['password']),
            'JABATAN_FUNGSIONAL' => $validated['jabatan_fungsional'] ?? null,
            'IS_DELETE'          => 0,
        ]);

        return response()->json([
            'message' => 'Karyawan berhasil didaftarkan',
            'karyawan' => [
                'nip'                => $karyawan->NIP_KARYAWAN,
                'nama'               => $karyawan->NAMA_KARYAWAN,
                'email'              => $karyawan->EMAIL_KARYAWAN,
                'jabatan_fungsional' => $karyawan->JABATAN_FUNGSIONAL,
            ],
        ], 201);
    }

    public function registerSiswa(Request $request)
    {
        $validated = $request->validate([
            'nisn'     => 'required|string|size:10|unique:mst_siswa,NISN_SISWA',
            'nama'     => 'required|string|max:100',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // ID_SISWA_TETAP belum auto-increment di DB, generate manual
        $nextId = (DB::table('mst_siswa')->max('ID_SISWA_TETAP') ?? 0) + 1;

        $siswa = MstSiswa::create([
            'ID_SISWA_TETAP'   => $nextId,
            'NISN_SISWA'       => $validated['nisn'],
            'NAMA_SISWA_TETAP' => $validated['nama'],
            'PASSWORD_SISWA'   => Hash::make($validated['password']),
            'IS_DELETE'        => 0,
        ]);

        return response()->json([
            'message' => 'Siswa berhasil didaftarkan',
            'siswa' => [
                'id'   => $siswa->ID_SISWA_TETAP,
                'nisn' => $siswa->NISN_SISWA,
                'nama' => $siswa->NAMA_SISWA_TETAP,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email|required_without:nisn',
            'nisn' => 'nullable|string|required_without:email',
            'password' => 'required|string',
            'role' => 'nullable|in:siswa,ortu',
        ]);

        $password = $request->password;
        $requestedRole = $request->input('role', 'siswa');

        if ($request->filled('email')) {
            return $this->loginKaryawan($request, $password);
        }

        return $this->loginSiswaAtauOrtu($request, $password, $requestedRole);
    }

    private function loginKaryawan(Request $request, string $password)
    {
        $email = strtolower(trim($request->email));

        $karyawan = $this->resolveLoginKaryawanByEmail($email, $password);

        if ($karyawan) {
            $roles = $this->resolveAvailableRolesForKaryawan($karyawan);
            $role = $this->pickHighestPriorityRole($roles);
            $abilities = array_map(fn (string $item) => 'role:' . $item, $roles);
            $token = $karyawan->createToken('auth_token', $abilities)->plainTextToken;
            $usernameLog = $this->getUsername($karyawan);

            $this->simpanAccessLog($usernameLog, $role);
            $this->activityLogWriter->logCustom(
                $karyawan,
                'LOGIN',
                '/api/login',
                'User berhasil login ke sistem sebagai karyawan.'
            );

            return response()->json([
                'message' => 'Login berhasil',
                'token' => $token,
                'user' => [
                    'id' => $karyawan->NIP_KARYAWAN,
                    'nama' => $karyawan->NAMA_KARYAWAN,
                    'email' => $karyawan->EMAIL_KARYAWAN,
                    'role' => $role,
                    'type' => 'karyawan',
                ],
            ], 200);
        }

        $this->activityLogWriter->logAnonymous(
            'LOGIN FAILED',
            '/api/login',
            'Percobaan login karyawan gagal karena email atau password salah.',
            $email !== '' ? $email : 'guest',
            'karyawan'
        );

        return response()->json([
            'message' => 'Email atau password salah',
        ], 401);
    }

    private function loginSiswaAtauOrtu(Request $request, string $password, string $requestedRole)
    {
        $nisn = trim((string) $request->nisn);
        $siswa = $this->findActiveSiswaByNisn($nisn);

        if (!$siswa || !$this->matchPassword($password, $siswa->PASSWORD_SISWA)) {
            $this->activityLogWriter->logAnonymous(
                'LOGIN FAILED',
                '/api/login',
                'Percobaan login siswa atau ortu gagal karena NISN atau password salah.',
                $nisn !== '' ? $nisn : 'guest',
                $requestedRole
            );

            return response()->json([
                'message' => 'NISN atau password salah',
            ], 401);
        }

        if ($requestedRole === 'ortu' && !$this->canLoginAsOrtu($siswa)) {
            $this->activityLogWriter->logAnonymous(
                'LOGIN FAILED',
                '/api/login',
                'Percobaan login ortu gagal karena data orang tua tidak ditemukan.',
                $nisn !== '' ? $nisn : 'guest',
                'ortu'
            );

            return response()->json([
                'message' => 'Data orang tua tidak ditemukan untuk siswa ini',
            ], 422);
        }

        if (!$this->canLoginWithRequestedSiswaRole($siswa, $requestedRole)) {
            $this->activityLogWriter->logAnonymous(
                'LOGIN FAILED',
                '/api/login',
                'Percobaan login gagal karena role yang diminta tidak diizinkan untuk akun siswa.',
                $nisn !== '' ? $nisn : 'guest',
                $requestedRole
            );

            return response()->json([
                'message' => 'Role login tidak diizinkan untuk akun ini',
            ], 403);
        }

        $token = $siswa->createToken('auth_token', ['role:' . $requestedRole])->plainTextToken;
        $usernameLog = $this->getUsername($siswa);

        $this->simpanAccessLog($usernameLog, $requestedRole);
        $this->activityLogWriter->logCustom(
            $siswa,
            'LOGIN',
            '/api/login',
            'User berhasil login ke sistem sebagai ' . $requestedRole . '.'
        );

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $this->buildSiswaUserPayload($siswa, $requestedRole),
        ], 200);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        if ($user instanceof Karyawan) {
            return response()->json([
                'user' => [
                    'id' => $user->NIP_KARYAWAN,
                    'nama' => $user->NAMA_KARYAWAN,
                    'email' => $user->EMAIL_KARYAWAN,
                    'role' => $this->getRole($user),
                    'type' => 'karyawan',
                ],
            ], 200);
        }

        if ($user instanceof MstSiswa) {
            return response()->json([
                'user' => [
                    ...$this->buildSiswaUserPayload($user, $this->getRole($user)),
                ],
            ], 200);
        }

        return response()->json([
            'message' => 'User tidak ditemukan',
        ], 404);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        $usernameLog = $this->getUsername($user);
        $role = $this->getRole($user);

        AccessLog::where('USERNAME', substr($usernameLog, 0, 25))
            ->where('ROLE', $this->normalizeAccessLogRole($role))
            ->whereNull('END_LOGIN')
            ->update([
                'END_LOGIN' => now(),
            ]);

        $this->activityLogWriter->logCustom(
            $user,
            'LOGOUT',
            '/api/logout',
            'User berhasil logout dari sistem.'
        );

        $user->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Berhasil logout',
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        if ($user instanceof Karyawan) {
            $validated = $request->validate([
                'nama' => 'required|string|max:50',
                'email' => [
                    'required',
                    'email',
                    'max:100',
                    Rule::unique('mst_karyawan', 'EMAIL_KARYAWAN')->ignore($user->NIP_KARYAWAN, 'NIP_KARYAWAN'),
                ],
            ]);

            $user->fill([
                'NAMA_KARYAWAN' => $validated['nama'],
                'EMAIL_KARYAWAN' => strtolower(trim($validated['email'])),
            ])->save();

            return response()->json([
                'message' => 'Profil berhasil diperbarui',
                'user' => [
                    'id' => $user->NIP_KARYAWAN,
                    'nama' => $user->NAMA_KARYAWAN,
                    'email' => $user->EMAIL_KARYAWAN,
                    'role' => $this->getRole($user),
                    'type' => 'karyawan',
                ],
            ]);
        }

        if ($user instanceof MstSiswa) {
            $validated = $request->validate([
                'nama' => 'required|string|max:100',
            ]);

            $user->fill([
                'NAMA_SISWA_TETAP' => $validated['nama'],
            ])->save();

            return response()->json([
                'message' => 'Profil berhasil diperbarui',
                'user' => $this->buildSiswaUserPayload($user, $this->getRole($user)),
            ]);
        }

        return response()->json([
            'message' => 'User tidak ditemukan',
        ], 404);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated',
            ], 401);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $currentPassword = $this->getStoredPassword($user);

        if (!$this->matchPassword($validated['current_password'], $currentPassword)) {
            return response()->json([
                'message' => 'Password saat ini tidak sesuai',
            ], 422);
        }

        $hashedPassword = Hash::make($validated['new_password']);

        if ($user instanceof Karyawan) {
            $user->fill([
                'PASSWORD_KARYAWAN' => $hashedPassword,
            ])->save();
        } elseif ($user instanceof MstSiswa) {
            $user->fill([
                'PASSWORD_SISWA' => $hashedPassword,
            ])->save();
        } else {
            return response()->json([
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Password berhasil diperbarui',
        ]);
    }

    private function findActiveKaryawanByEmail(string $email)
    {
        return Karyawan::where('EMAIL_KARYAWAN', $email)
            ->where(function ($query) {
                $query->whereNull('IS_DELETE')
                    ->orWhere('IS_DELETE', 0);
            })
            ->withCount(['jadwal', 'guruMapel'])
            ->orderByDesc('jadwal_count')
            ->orderByDesc('guru_mapel_count')
            ->orderBy('NIP_KARYAWAN')
            ->get();
    }

    private function resolveLoginKaryawanByEmail(string $email, string $password): ?Karyawan
    {
        return $this->findActiveKaryawanByEmail($email)
            ->filter(fn (Karyawan $karyawan) => $this->matchPassword($password, $karyawan->PASSWORD_KARYAWAN))
            ->sortBy([
                fn (Karyawan $karyawan) => ctype_digit((string) $karyawan->NIP_KARYAWAN) ? 0 : 1,
                fn (Karyawan $karyawan) => -1 * (int) ($karyawan->jadwal_count ?? 0),
                fn (Karyawan $karyawan) => -1 * (int) ($karyawan->guru_mapel_count ?? 0),
                fn (Karyawan $karyawan) => (string) $karyawan->NIP_KARYAWAN,
            ])
            ->first();
    }

    private function findActiveSiswaByNisn(string $nisn): ?MstSiswa
    {
        return MstSiswa::where('NISN_SISWA', $nisn)
            ->where(function ($query) {
                $query->whereNull('IS_DELETE')
                    ->orWhere('IS_DELETE', 0);
            })
            ->first();
    }

    private function canLoginAsOrtu(MstSiswa $siswa): bool
    {
        return $this->hasParentIdentity($siswa);
    }

    private function canLoginWithRequestedSiswaRole(MstSiswa $siswa, string $requestedRole): bool
    {
        $userKey = (string) $siswa->ID_SISWA_TETAP;

        if ($this->hasRoleAssignment('siswa', $userKey, $requestedRole)) {
            return true;
        }

        return empty($this->getAssignedRolesByUser('siswa', $userKey))
            && in_array($requestedRole, $this->resolveAvailableRolesForSiswa($siswa), true);
    }

    private function buildSiswaUserPayload(MstSiswa $siswa, string $role): array
    {
        if ($role === 'ortu') {
            return [
                'id' => $siswa->ID_SISWA_TETAP,
                'nama' => $siswa->NAMA_ORTU_SISWA ?: $siswa->NAMA_SISWA_TETAP,
                'nama_siswa' => $siswa->NAMA_SISWA_TETAP,
                'nisn' => $siswa->NISN_SISWA,
                'role' => 'ortu',
                'type' => 'ortu',
            ];
        }

        return [
            'id' => $siswa->ID_SISWA_TETAP,
            'nama' => $siswa->NAMA_SISWA_TETAP,
            'nisn' => $siswa->NISN_SISWA,
            'role' => 'siswa',
            'type' => 'siswa',
        ];
    }

    private function simpanAccessLog(string $username, string $role): void
    {
        $nextId = (AccessLog::max('ID_ACCESS_LOG') ?? 0) + 1;

        AccessLog::create([
            'ID_ACCESS_LOG' => $nextId,
            'USERNAME' => $this->normalizeLogUsername($username),
            'ROLE' => $this->normalizeAccessLogRole($role),
            'START_LOGIN' => now(),
            'END_LOGIN' => null,
        ]);
    }

    private function matchPassword(string $inputPassword, ?string $storedPassword): bool
    {
        if (! $storedPassword) {
            return false;
        }

        // Beberapa data lama masih menyimpan password plaintext.
        // Bandingkan plaintext lebih dulu agar tidak memicu exception dari Hash::check.
        if (hash_equals($storedPassword, $inputPassword)) {
            return true;
        }

        return Hash::check($inputPassword, $storedPassword);
    }

    private function getStoredPassword($user): ?string
    {
        if ($user instanceof Karyawan) {
            return $user->PASSWORD_KARYAWAN;
        }

        if ($user instanceof MstSiswa) {
            return $user->PASSWORD_SISWA;
        }

        return null;
    }

}
