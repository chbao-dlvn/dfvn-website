<?php

namespace App\Http\Middleware;

use App\Models\ApiLog;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogApiRequestResponse
{
    private const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'access_token',
        'refresh_token',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $responseId = (string) Str::uuid();
        $request->attributes->set('_api_log_start', microtime(true));
        $request->attributes->set('response_id', $responseId);

        $response = $next($request);

        $response->headers->set('X-Response-Id', $responseId);

        if ($response instanceof JsonResponse) {
            $payload = $response->getData(true);
            if (is_array($payload)) {
                $response->setData(['response_id' => $responseId] + $payload);
            }
        }

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            $start = (float) $request->attributes->get('_api_log_start', microtime(true));

            ApiLog::create([
                'response_id' => (string) $request->attributes->get('response_id', (string) Str::uuid()),
                'user_id' => $request->user()?->id,
                'method' => $request->method(),
                'url' => mb_substr($request->fullUrl(), 0, 500),
                'route_name' => $request->route()?->getName(),
                'ip' => $request->ip(),
                'status_code' => $response->getStatusCode(),
                'duration_ms' => round((microtime(true) - $start) * 1000, 2),
                'request_body' => $this->maskSensitive($request->all()),
                'response_body' => $this->formatResponseBody($response),
                'created_at' => now(),
            ]);
        } catch (Throwable) {}
    }

    private function maskSensitive(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array((string) $key, self::SENSITIVE_KEYS, true)) {
                $data[$key] = '***';
            } elseif (is_array($value)) {
                $data[$key] = $this->maskSensitive($value);
            }
        }

        return $data;
    }

    private function formatResponseBody(Response $response): ?string
    {
        $content = $response->getContent();
        if ($content === false || $content === '') {
            return null;
        }

        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return json_encode($this->maskSensitive($decoded), JSON_UNESCAPED_UNICODE);
        }

        return mb_substr($content, 0, 5000);
    }
}
