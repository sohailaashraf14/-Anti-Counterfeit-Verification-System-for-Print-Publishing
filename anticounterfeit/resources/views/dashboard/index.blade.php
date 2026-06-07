<!-- resources/views/dashboard/index.blade.php (stats section) -->

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Total Documents -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Documents</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total_documents'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-600 font-medium">{{ $stats['active_documents'] }} active</span>
            <span class="text-gray-400 mx-2">·</span>
            <span class="text-red-500">{{ $stats['revoked_documents'] }} revoked</span>
        </div>
    </div>

    <!-- Total Scans -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Verifications</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['total_scans']) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
        <p class="mt-4 text-sm text-gray-500">
            <span class="text-blue-600 font-medium">{{ $stats['scans_today'] }}</span> scans today
        </p>
    </div>

    <!-- Open Alerts -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6
                {{ $stats['critical_alerts'] > 0 ? 'border-red-200 bg-red-50' : '' }}">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Open Alerts</p>
                <p class="text-3xl font-bold {{ $stats['open_alerts'] > 0 ? 'text-red-600' : 'text-gray-900' }} mt-1">
                    {{ $stats['open_alerts'] }}
                </p>
            </div>
            <div class="w-12 h-12 {{ $stats['open_alerts'] > 0 ? 'bg-red-100' : 'bg-gray-50' }} rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 {{ $stats['open_alerts'] > 0 ? 'text-red-600' : 'text-gray-400' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
        @if($stats['critical_alerts'] > 0)
            <p class="mt-4 text-sm text-red-600 font-medium">
                ⚠️ {{ $stats['critical_alerts'] }} critical alert(s) need immediate attention
            </p>
        @endif
    </div>

</div>
