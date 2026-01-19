<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    const CACHE_DURATION = [
        'dashboard_stats' => 300,      // 5 minutes
        'recent_activities' => 120,    // 2 minutes
        'chart_data' => 600,          // 10 minutes
        'user_menu' => 1800,          // 30 minutes
        'reports' => 900,             // 15 minutes
        'notifications' => 60,        // 1 minute
    ];

    public static function getCacheKey($type, ...$params): string
    {
        $userId = auth()->id() ?? 'guest';
        $branchId = auth()->user()->branch_id ?? 'all';
        
        return "{$type}_{$userId}_{$branchId}_" . implode('_', $params);
    }

    public static function remember($type, $callback, ...$params)
    {
        $key = self::getCacheKey($type, ...$params);
        $duration = self::CACHE_DURATION[$type] ?? 300;
        
        return Cache::remember($key, $duration, $callback);
    }

    public static function forget($type, ...$params): bool
    {
        $key = self::getCacheKey($type, ...$params);
        return Cache::forget($key);
    }

    public static function flush($pattern = null): void
    {
        if ($pattern) {
            // Clear cache keys matching pattern (if Redis is available)
            Cache::flush();
        } else {
            Cache::flush();
        }
    }

    public static function invalidateUserCache($userId = null): void
    {
        $userId = $userId ?? auth()->id();
        
        // Clear all user-specific caches
        foreach (array_keys(self::CACHE_DURATION) as $type) {
            self::forget($type);
        }
    }

    public static function warmupCache(): void
    {
        // Pre-load frequently accessed data
        if (auth()->check()) {
            $user = auth()->user();
            $branchId = $user->branch_id;
            
            // Warmup dashboard stats
            self::remember('dashboard_stats', function() use ($branchId) {
                // Load dashboard data
                return app(\App\Http\Controllers\DashboardController::class)->getStatistics($branchId, now()->startOfMonth(), now()->endOfMonth());
            });
        }
    }
}