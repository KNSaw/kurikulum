<?php

namespace App\Support;

use App\Models\AccessLog;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogWriter
{
    use ResolvesUserContext;

    public function logRequest(Request $request, int $statusCode): void
    {
        $user = $request->user();

        if (!$request->is('api/*')) {
            return;
        }

        $method = strtoupper($request->method());
        $path = '/' . ltrim($request->path(), '/');
        $inputKeys = array_keys($request->except(['password', 'password_confirmation', 'current_password', 'new_password']));

        $activityName = $this->truncate($method . ' ' . $path, 100);
        $relatedData = $this->truncate(
            empty($inputKeys) ? ($request->route()?->getName() ?? $path) : implode(',', $inputKeys),
            100
        );
        $description = $this->truncate(
            'User mengakses ' . $method . ' ' . $path . ' dengan status ' . $statusCode . '.',
            255
        );

        $this->writeActivityLog(
            $user,
            $activityName,
            $relatedData,
            $description,
            $this->resolveActorUsername($request, $user),
            $this->resolveActorRole($request, $user)
        );
    }

    public function logCustom($user, string $activityName, string $relatedData, string $description): void
    {
        $this->writeActivityLog(
            $user,
            $this->truncate($activityName, 100),
            $this->truncate($relatedData, 100),
            $this->truncate($description, 255),
            $user ? $this->normalizeLogUsername($this->getUsername($user)) : 'guest',
            $user ? $this->normalizeActivityRole($this->getRole($user)) : 'guest',
        );
    }

    public function logAnonymous(string $activityName, string $relatedData, string $description, string $username = 'guest', string $role = 'guest'): void
    {
        $this->writeActivityLog(
            null,
            $this->truncate($activityName, 100),
            $this->truncate($relatedData, 100),
            $this->truncate($description, 255),
            $this->truncate($username, 25),
            $this->truncate($role, 100),
        );
    }

    private function writeActivityLog($user, string $activityName, string $relatedData, string $description, string $username, string $role): void
    {
        $accessLog = null;

        if ($user) {
            $accessLog = AccessLog::where('USERNAME', $username)
                ->where('ROLE', $this->normalizeAccessLogRole($role))
                ->orderByRaw('CASE WHEN END_LOGIN IS NULL THEN 0 ELSE 1 END')
                ->orderByDesc('ID_ACCESS_LOG')
                ->first();
        }

        $nextActivityId = (ActivityLog::max('ID_ACTIVITY_LOG') ?? 0) + 1;

        ActivityLog::create([
            'ID_ACTIVITY_LOG' => $nextActivityId,
            'ID_ACCESS_LOG' => $accessLog?->ID_ACCESS_LOG,
            'EVENT_TIME' => now(),
            'ACTOR_USERNAME' => $username,
            'ACTOR_ROLE' => $role,
            'ACTIVITY_NAME' => $activityName,
            'RELATED_DATA' => $relatedData,
            'ACTIVITY_DESCRIPTION' => $description,
        ]);
    }

    private function truncate(string $value, int $limit): string
    {
        return mb_substr($value, 0, $limit);
    }

    private function resolveActorUsername(Request $request, $user): string
    {
        if ($user) {
            return $this->normalizeLogUsername($this->getUsername($user));
        }

        if ($request->filled('email')) {
            return $this->truncate((string) strtolower(trim((string) $request->input('email'))), 25);
        }

        if ($request->filled('nisn')) {
            return $this->truncate(trim((string) $request->input('nisn')), 25);
        }

        return 'guest';
    }

    private function resolveActorRole(Request $request, $user): string
    {
        if ($user) {
            return $this->normalizeActivityRole($this->getRole($user));
        }

        if ($request->is('api/login')) {
            if ($request->filled('email')) {
                return 'karyawan';
            }

            return $this->truncate((string) $request->input('role', 'siswa'), 100);
        }

        return 'guest';
    }
}
