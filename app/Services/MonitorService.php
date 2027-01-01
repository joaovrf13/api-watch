<?php

namespace App\Services;

use App\Models\Monitor;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MonitorService
{
    public function __construct(private UrlSafetyService $urlSafetyService) {}

    public function check(Monitor $monitor)
    {
        if (! $this->urlSafetyService->isSafe($monitor->url_api)) {
            return;
        }

        $startTime = microtime(true);
        $errorMessage = null;

        try {

            $response = Http::timeout(5)->withoutRedirecting()->get($monitor->url_api);

            $statusCode = $response->status();

            $status = $response->successful() ? 'online' : 'offline'; // funciona como um if e else, ? se a condição for verdadeira, : se a condição for falsa

        } catch (ConnectionException $e) {
            $status = 'offline';
            $statusCode = null;
            $errorMessage = $e->getMessage();
        } finally {
            $endTime = microtime(true);
            $responseTime = (int) round(($endTime - $startTime) * 1000);
        }

        $monitor->checks()->create([
            'status' => $status,
            'status_code' => $statusCode,
            'response_time' => $responseTime,
            'error_message' => $errorMessage,
            'checked_at' => now(),
        ]);

    }
}
