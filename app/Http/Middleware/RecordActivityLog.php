<?php

namespace App\Http\Middleware;

use App\Support\ActivityLogWriter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RecordActivityLog
{
    public function __construct(
        private readonly ActivityLogWriter $activityLogWriter = new ActivityLogWriter(),
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        try {
            $response = $next($request);
        } catch (Throwable $exception) {
            $this->activityLogWriter->logRequest(
                $request,
                $this->resolveExceptionStatusCode($exception)
            );

            throw $exception;
        }

        $this->activityLogWriter->logRequest($request, $response->getStatusCode());

        return $response;
    }

    private function resolveExceptionStatusCode(Throwable $exception): int
    {
        if (method_exists($exception, 'status')) {
            $status = (int) $exception->status();

            if ($status > 0) {
                return $status;
            }
        }

        if (method_exists($exception, 'getStatusCode')) {
            $status = (int) $exception->getStatusCode();

            if ($status > 0) {
                return $status;
            }
        }

        return 500;
    }
}
