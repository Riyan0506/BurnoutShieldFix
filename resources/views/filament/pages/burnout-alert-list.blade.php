<x-filament-panels::page>
    <div class="space-y-4">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                    <span>🔔</span> Burnout Alerts
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Complete list of employee burnout risk assessments
                </p>
            </div>
        </div>

        {{ $this->table }}
    </div>
</x-filament-panels::page>