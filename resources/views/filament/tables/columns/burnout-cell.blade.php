<div class="flex items-center gap-2">
    <span class="text-sm font-semibold text-gray-900 dark:text-white tabular-nums">{{ number_format($value, 0) }}%</span>
    <span class="text-xs font-medium px-2 py-0.5 rounded-full
        @if($badgeColor === 'danger')
            bg-[#EF4444]/20 dark:bg-[#EF4444]/30 text-[#EF4444] dark:text-red-300
        @elseif($badgeColor === 'warning')
            bg-[#FACC15]/20 dark:bg-[#FACC15]/30 text-[#CA8A04] dark:text-yellow-300
        @else
            bg-[#22C55E]/20 dark:bg-[#22C55E]/30 text-[#15803D] dark:text-emerald-300
        @endif
    ">
        {{ $riskLevel }}
    </span>
</div>