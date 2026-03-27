<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ResponseCache
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Clear cache on POST/PUT/DELETE/PATCH requests
        if (in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            // Clear all response cache
            $this->clearCache();
            return $next($request);
        }

        // Only cache GET requests
        if ($request->method() !== 'GET') {
            return $next($request);
        }

        // Don't cache authenticated requests
        if (auth()->check() || auth('customers')->check()) {
            return $next($request);
        }

        // Generate cache key
        $cacheKey = 'response_cache_' . md5($request->fullUrl());

        // Try to get cached response
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return response($cached['content'], $cached['status'], $cached['headers']);
        }

        // Get response
        $response = $next($request);

        // Only cache successful responses
        if ($response->getStatusCode() === 200) {
            Cache::put($cacheKey, [
                'content' => $response->getContent(),
                'status' => $response->getStatusCode(),
                'headers' => $response->headers->all(),
            ], now()->addHours(12));
        }

        return $response;
    }

    /**
     * Clear all response cache
     */
    protected function clearCache()
    {
        try {
            // Clear cache by pattern (if using Redis)
            if (config('cache.default') === 'redis') {
                try {
                    $redis = Cache::getStore()->getRedis();
                    $keys = $redis->keys('*response_cache_*');
                    if ($keys) {
                        foreach ($keys as $key) {
                            $redis->del($key);
                        }
                    }
                } catch (\Exception $e) {
                    // Fallback to flush if pattern matching fails
                    Cache::flush();
                }
            } else {
                // For file/memcached cache, clear the entire cache
                Cache::flush();
            }
        } catch (\Exception $e) {
            // Silently fail if cache clearing fails
        }
    }
}

