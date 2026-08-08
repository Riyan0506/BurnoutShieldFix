<div class="fi-widget-card dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">

    {{-- Header --}}
    <div class="px-4 pt-4 pb-0 flex items-center justify-between">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white flex items-center gap-2">
            <span>🔔</span>
            <span>Burnout Alerts</span>
            @if(count($alerts) > 0)
            <span class="inline-flex items-center justify-center w-5 h-5 text-[10px] font-bold rounded-full bg-red-600 text-white">
                {{ count($alerts) }}
            </span>
            @endif
        </h3>
        @if(count($alerts) > 0)
        <a href="{{ url('/admin/burnout-alerts') }}"
           class="text-xs font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 transition-colors flex items-center gap-1">
            View All
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
        @endif
    </div>

    {{-- Content area --}}
    <div class="p-3">
        @if(count($alerts) > 0)
            <div class="space-y-2">
                @foreach($alerts as $alert)
                @php
                    $riskLevel = $alert['risk_level'];
                    $badgeBg = match($riskLevel) {
                        'Severe'   => 'bg-red-600',
                        'High'     => 'bg-red-500',
                        'Moderate' => 'bg-yellow-500',
                        default    => 'bg-emerald-500',
                    };
                @endphp

                <div class="flex items-center gap-2.5 p-2 rounded-lg border border-gray-100 dark:border-gray-700
                            bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">

                    {{-- Small Avatar Circle - NO background shape, just simple circle --}}
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0
                                {{ $badgeBg }} text-white shadow-sm">
                        {{ strtoupper(substr($alert['name'], 0, 1)) }}
                    </div>

                    {{-- Name + Risk Badge --}}
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-medium text-gray-900 dark:text-white truncate leading-tight">
                            {{ $alert['name'] }}
                        </div>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold {{ $badgeBg }} text-white mt-0.5">
                            {{ $riskLevel }}
                        </span>
                    </div>

                    {{-- Burnout Percentage - Clear in both modes --}}
                    <div class="text-right flex-shrink-0">
                        <span class="text-sm font-bold text-gray-900 dark:text-white">
                            {{ number_format($alert['avg_burnout'], 0) }}%
                        </span>
                    </div>

                    {{-- View Arrow --}}
                    <a href="{{ url('/admin/burnout-alerts') }}"
                       class="flex-shrink-0 text-gray-400 dark:text-gray-500 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center text-center py-4">
                <svg class="w-8 h-8 text-gray-400 dark:text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">No burnout alerts.</p>
            </div>
        @endif
    </div>
</div>
