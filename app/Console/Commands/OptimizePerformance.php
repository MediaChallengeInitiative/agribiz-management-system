<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OptimizePerformance extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'performance:optimize {--cache-only : Only optimize cache}';

    /**
     * The console command description.
     */
    protected $description = 'Optimize application performance by clearing caches and optimizing configurations';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting Performance Optimization...');

        if (!$this->option('cache-only')) {
            // Clear and optimize configuration
            $this->info('📁 Optimizing configuration cache...');
            Artisan::call('config:cache');
            $this->line('   ✅ Configuration cached');

            // Clear and optimize routes
            $this->info('🛣️  Optimizing route cache...');
            Artisan::call('route:cache');
            $this->line('   ✅ Routes cached');

            // Clear and optimize views
            $this->info('👁️  Optimizing view cache...');
            Artisan::call('view:cache');
            $this->line('   ✅ Views cached');

            // Optimize autoloader
            $this->info('⚡ Optimizing autoloader...');
            Artisan::call('optimize');
            $this->line('   ✅ Autoloader optimized');
        }

        // Clear application cache
        $this->info('🧹 Clearing application cache...');
        Cache::flush();
        $this->line('   ✅ Application cache cleared');

        // Optimize database
        $this->info('🗃️  Optimizing database...');
        $this->optimizeDatabase();
        $this->line('   ✅ Database optimized');

        // Show performance tips
        $this->displayPerformanceTips();

        $this->info('');
        $this->info('🎉 Performance optimization completed successfully!');
        
        return 0;
    }

    private function optimizeDatabase()
    {
        try {
            // For SQLite, we can analyze tables
            if (config('database.default') === 'sqlite') {
                DB::statement('ANALYZE');
                DB::statement('VACUUM');
            }
            
            // For MySQL, optimize tables
            if (config('database.default') === 'mysql') {
                $tables = DB::select('SHOW TABLES');
                foreach ($tables as $table) {
                    $tableName = array_values((array)$table)[0];
                    DB::statement("OPTIMIZE TABLE `{$tableName}`");
                }
            }
        } catch (\Exception $e) {
            $this->warn('Database optimization skipped: ' . $e->getMessage());
        }
    }

    private function displayPerformanceTips()
    {
        $this->info('');
        $this->info('💡 Performance Tips:');
        $this->line('   • Use "php artisan performance:optimize" regularly');
        $this->line('   • Monitor slow queries with "php artisan db:monitor"');
        $this->line('   • Use Redis for caching in production');
        $this->line('   • Enable OPcache in production');
        $this->line('   • Use a CDN for static assets');
        $this->line('   • Consider using Laravel Octane for even better performance');
        
        // Show current performance status
        $this->info('');
        $this->info('📊 Current Status:');
        $this->line('   • Cache Driver: ' . config('cache.default'));
        $this->line('   • Database Driver: ' . config('database.default'));
        $this->line('   • Queue Driver: ' . config('queue.default'));
        $this->line('   • Session Driver: ' . config('session.driver'));
    }
}
