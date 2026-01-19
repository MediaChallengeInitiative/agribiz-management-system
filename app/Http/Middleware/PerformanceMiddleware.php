<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PerformanceMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        $startMemory = memory_get_usage();
        
        // Enable query logging for development
        if (app()->environment('local')) {
            DB::enableQueryLog();
        }

        $response = $next($request);

        $endTime = microtime(true);
        $endMemory = memory_get_usage();

        // Calculate performance metrics
        $executionTime = round(($endTime - $startTime) * 1000, 2); // in ms
        $memoryUsed = round(($endMemory - $startMemory) / 1024 / 1024, 2); // in MB
        $peakMemory = round(memory_get_peak_usage() / 1024 / 1024, 2); // in MB

        // Log slow requests (> 1 second)
        if ($executionTime > 1000) {
            Log::warning('Slow request detected', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'execution_time' => $executionTime . 'ms',
                'memory_used' => $memoryUsed . 'MB',
                'peak_memory' => $peakMemory . 'MB',
                'user_id' => auth()->id(),
            ]);
        }

        // Add performance headers for debugging
        if (app()->environment('local')) {
            $response->headers->set('X-Execution-Time', $executionTime . 'ms');
            $response->headers->set('X-Memory-Usage', $memoryUsed . 'MB');
            $response->headers->set('X-Peak-Memory', $peakMemory . 'MB');
            
            if (DB::getQueryLog()) {
                $queryCount = count(DB::getQueryLog());
                $response->headers->set('X-Database-Queries', $queryCount);
                
                // Log queries if too many
                if ($queryCount > 50) {
                    Log::warning('High query count detected', [
                        'url' => $request->fullUrl(),
                        'query_count' => $queryCount,
                        'execution_time' => $executionTime . 'ms',
                    ]);
                }
            }
        }

        return $response;
    }
}
