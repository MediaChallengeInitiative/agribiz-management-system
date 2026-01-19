@php
    // Get recent activities from the database with error handling
    try {
        $recentActivities = \App\Models\ActivityLog::with(['causer' => function($query) {
                $query->select('id', 'name');
            }])
            ->latest()
            ->limit(6)
            ->get();
    } catch (Exception $e) {
        $recentActivities = collect(); // Return empty collection on error
    }
    
    $iconMap = [
        'farmer' => 'fas fa-user-plus text-green-600',
        'loan' => 'fas fa-hand-holding-usd text-blue-600',
        'purchase' => 'fas fa-shopping-cart text-purple-600',
        'sale' => 'fas fa-cash-register text-indigo-600',
        'employee' => 'fas fa-user-tie text-gray-600',
        'system' => 'fas fa-cog text-orange-600'
    ];
    
    function timeAgo($datetime) {
        try {
            if (is_string($datetime)) {
                $time = time() - strtotime($datetime);
            } elseif ($datetime instanceof \Carbon\Carbon) {
                $time = $datetime->diffInSeconds(now());
            } else {
                return 'recently';
            }
            
            if ($time < 60) return 'just now';
            if ($time < 3600) return floor($time / 60) . ' minutes ago';
            if ($time < 86400) return floor($time / 3600) . ' hours ago';
            if ($time < 2592000) return floor($time / 86400) . ' days ago';
            if ($time < 31536000) return floor($time / 2592000) . ' months ago';
            
            return floor($time / 31536000) . ' years ago';
        } catch (Exception $e) {
            return 'recently';
        }
    }
@endphp

<div class="rounded-lg bg-white shadow">
    <div class="px-4 py-5 sm:p-6">
        <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Activities</h3>
        <div class="mt-6 flow-root">
            <ul role="list" class="-mb-8">
                @forelse($recentActivities as $activity)
                    <li>
                        <div class="relative pb-8">
                            @if(!$loop->last)
                                <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            @endif
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="{{ $iconMap[$activity->log_name] ?? 'fas fa-circle text-gray-400' }} text-sm"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">{{ $activity->description }}</p>
                                        @if($activity->causer && $activity->causer->name)
                                            <p class="text-xs text-gray-500">by {{ $activity->causer->name }}</p>
                                        @endif
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        {{ timeAgo($activity->created_at) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @empty
                    <!-- Fallback sample activities if no data -->
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="fas fa-user-plus h-4 w-4 text-green-600"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">New farmer registered: Michael Nakimuli</p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        11 minutes ago
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="fas fa-user-plus h-4 w-4 text-green-600"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">New farmer registered: Emmanuel Wasswa</p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        11 minutes ago
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="fas fa-user-plus h-4 w-4 text-green-600"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">New farmer registered: Margaret Mukasa</p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        11 minutes ago
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="fas fa-hand-holding-usd h-4 w-4 text-blue-600"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">Loan issued to Peter Nakimuli - UGX 1,778,274</p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        1 month ago
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative pb-8">
                            <span class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="fas fa-hand-holding-usd h-4 w-4 text-blue-600"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">Loan issued to Moses Kyeyune - UGX 1,599,019</p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        1 month ago
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="relative">
                            <div class="relative flex space-x-3">
                                <div>
                                    <span class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center ring-8 ring-white">
                                        <i class="fas fa-hand-holding-usd h-4 w-4 text-blue-600"></i>
                                    </span>
                                </div>
                                <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                    <div>
                                        <p class="text-sm text-gray-900">Loan issued to Robert Kato - UGX 1,855,485</p>
                                    </div>
                                    <div class="whitespace-nowrap text-right text-xs text-gray-500">
                                        2 months ago
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforelse
            </ul>
        </div>
        <div class="mt-6">
            <a href="#" class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                View all activity
            </a>
        </div>
    </div>
</div>