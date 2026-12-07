<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function health(): JsonResponse
    {
        $dbOk = false;
        $cacheOk = false;

        try {
            DB::connection()->getPdo();
            DB::select('SELECT 1');
            $dbOk = true;
        } catch (\Throwable) {
            $dbOk = false;
        }

        try {
            $cacheKey = 'health_probe_'.md5((string) now()->timestamp);
            Cache::put($cacheKey, 'ok', 5);
            $cacheOk = Cache::get($cacheKey) === 'ok';
            Cache::forget($cacheKey);
        } catch (\Throwable) {
            $cacheOk = false;
        }

        $healthy = $dbOk && $cacheOk;

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'app' => config('app.name'),
            'database' => $dbOk ? 'ok' : 'error',
            'cache' => $cacheOk ? 'ok' : 'error',
            'timestamp' => now()->toIso8601String(),
        ], $healthy ? 200 : 503);
    }

    public function sitemap(): Response
    {
        $urls = [
            url('/'),
            route('help'),
            route('terms'),
            route('privacy'),
            route('login'),
            route('register'),
        ];

        $xml = view('seo.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
