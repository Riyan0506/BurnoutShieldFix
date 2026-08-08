@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle')
    Welcome back, {{ Auth::user()->name }}!
@endsection

@section('content')
<div class="space-y-4 sm:space-y-5">

{{-- ⚠️ Profile incomplete warning banner --}}
@if(!$profileComplete)
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 p-4 sm:p-5 bg-amber-50 border border-amber-200 rounded-xl mb-4 sm:mb-6">
    <span class="text-2xl flex-shrink-0">⚠️</span>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-amber-800">⚠ {{ __('Complete Your Profile') }}</p>
        <p class="text-xs text-amber-600 mt-0.5">{{ __('Please complete your demographic and career information before using the burnout prediction feature.') }}</p>
    </div>
    <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg transition-colors w-full sm:w-auto flex-shrink-0 text-center">{{ __('Complete Profile') }}</a>
</div>
@endif

{{-- ── Stat Cards ────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-4 sm:mb-6">

    {{-- Total Assessments --}}
    <div class="card p-4 sm:p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <span class="text-xs text-slate-400 font-medium bg-slate-100 px-2 py-0.5 rounded-full">{{ __('All Time') }}</span>
        </div>
        <div class="text-2xl sm:text-3xl font-bold text-slate-800">{{ $totalAssessments }}</div>
        <div class="text-sm text-slate-500 mt-1">{{ __('Total Assessments') }}</div>
    </div>

    {{-- Current Risk Level --}}
    <div class="card p-4 sm:p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <span class="text-base sm:text-lg">🔥</span>
            </div>
            @if($latestPrediction)
            <span class="text-xs font-medium px-2 py-0.5 rounded-full whitespace-nowrap
                {{ $latestPrediction->risk_level === 'Severe' ? 'bg-red-200 text-red-800' : ($latestPrediction->risk_level === 'High' ? 'bg-orange-100 text-orange-700' : ($latestPrediction->risk_level === 'Moderate' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')) }}">
                {{ \App\Support\BurnoutFeatures::translateRiskLevel($latestPrediction->risk_level) }}
            </span>
            @endif
        </div>
        <div class="text-2xl sm:text-3xl font-bold {{ $latestPrediction ? 'risk-'.strtolower($latestPrediction->risk_level) : 'text-slate-400' }}">
            {{ $latestPrediction ? \App\Support\BurnoutFeatures::translateRiskLevel($latestPrediction->risk_level) : 'N/A' }}
        </div>
        <div class="text-sm text-slate-500 mt-1">{{ __('Current Risk Level') }}</div>
    </div>

    {{-- Avg Burnout Probability --}}
    <div class="card p-4 sm:p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
        </div>
        <div class="text-2xl sm:text-3xl font-bold text-slate-800">{{ number_format($avgProbability, 1) }}%</div>
        <div class="text-sm text-slate-500 mt-1">{{ __('Avg. Burnout') }}</div>
    </div>

    {{-- Last Assessment Date --}}
    <div class="card p-4 sm:p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-9 h-9 sm:w-10 sm:h-10 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="text-xl sm:text-2xl font-bold text-slate-800 truncate">
            {{ $latestPrediction ? $latestPrediction->created_at->format('d M Y') : '—' }}
        </div>
        <div class="text-sm text-slate-500 mt-1">{{ __('Last Assessment') }}</div>
    </div>
</div>

{{-- ── Charts Row ────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-5 mb-4 sm:mb-6">

    {{-- Burnout Trend --}}
    <div class="card p-4 sm:p-5 xl:col-span-2 overflow-hidden">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 mb-3 sm:mb-4">
            <div>
                <h3 class="text-sm font-semibold text-slate-800">📈 {{ __('Burnout Trend') }}</h3>
            </div>
            <span class="text-xs text-slate-400">{{ __('Last') }} {{ count($trendData) }} {{ __('assessments') }}</span>
        </div>
        @if(count($trendData) > 0)
        <div class="w-full h-48 sm:h-56 lg:h-64">
            <canvas id="trendChart"></canvas>
        </div>
        @else
        <div class="flex flex-col items-center justify-center h-32 sm:h-48 text-slate-400">
            <span class="text-3xl mb-2">📊</span>
            <p class="text-sm">{{ __('No data yet. Take your first assessment!') }}</p>
        </div>
        @endif
    </div>

    {{-- Risk Distribution --}}
    <div class="card p-4 sm:p-5 overflow-hidden">
        <h3 class="text-sm font-semibold text-slate-800 mb-3 sm:mb-4">🍩 {{ __('Risk Distribution') }}</h3>
        @if($riskDist->sum() > 0)
        <div class="w-full h-48 sm:h-56 lg:h-64 flex items-center justify-center">
            <canvas id="riskChart"></canvas>
        </div>
        @else
        <div class="flex flex-col items-center justify-center h-32 sm:h-48 text-slate-400">
            <span class="text-3xl mb-2">📊</span>
            <p class="text-sm text-center">{{ __('No assessments yet') }}</p>
        </div>
        @endif
    </div>
</div>

    {{-- ── Today's Routine & Recommendations ──────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 mb-4 sm:mb-6">

        {{-- Upcoming Routine --}}
        <div class="card p-4 sm:p-5 overflow-hidden">
            <div class="flex items-start justify-between mb-3 sm:mb-4">
                <h3 class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ __('Upcoming Routine') }}
                </h3>
                <a href="{{ route('calendar.index') }}"
                   class="text-xs text-primary-500 hover:text-primary-700 font-medium flex items-center gap-1 transition-colors">
                    {{ __('View Calendar') }}
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            @if($upcomingEvents->count() > 0)
            <ul class="space-y-2 max-h-44 sm:max-h-52 overflow-y-auto">
                @foreach($upcomingEvents as $event)
                <li class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50 transition-colors group">
                    <div class="flex-shrink-0 w-12 text-center">
                        <div class="text-xs font-bold text-primary-600 leading-tight">
                            {{ $event->event_date->format('H:i') }}
                        </div>
                    </div>
                    <div class="w-px h-8 bg-slate-200 flex-shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-slate-700 truncate leading-tight">
                            {{ $event->recommendation ? $event->recommendation->getTranslatedTitle() : $event->title }}
                        </div>
                        @if($event->recommendation && $event->recommendation->category)
                        <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                            <span>{{ $event->recommendation->categoryIcon() }}</span>
                            <span class="capitalize">{{ $event->recommendation->category }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="flex-shrink-0 text-xs text-slate-400 text-right leading-tight">
                        {{ $event->event_date->format('d M') }}
                    </div>
                </li>
                @endforeach
            </ul>
            @else
            <div class="flex flex-col items-center justify-center h-28 sm:h-40 text-slate-400">
                <svg class="w-10 h-10 mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-sm text-center px-2">{{ __('No routine scheduled yet.') }}</p>
                <p class="text-xs text-slate-400 mt-1 text-center px-4">{{ __('Take an assessment to get AI recommendations and sync them to your calendar.') }}</p>
            </div>
            @endif
        </div>

    {{-- Latest Recommendations --}}
    <div class="card p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 mb-3">
            <h3 class="text-sm font-semibold text-slate-800">💡 {{ __('Latest Recommendations') }}</h3>
            @if($latestPrediction)
            <a href="{{ route('predictions.show', $latestPrediction->id) }}"
               class="text-xs text-primary-600 hover:underline font-medium whitespace-nowrap">{{ __('View All') }}</a>
            @endif
        </div>
        @if($latestPrediction && $recommendationCompletion['total'] > 0)
        <div class="mb-4">
            <div class="flex items-center justify-between mb-1.5">
                <span class="text-xs text-slate-500">{{ __('Completion Progress') }}</span>
                <span class="text-xs font-semibold text-primary-600">{{ $recommendationCompletion['percent'] }}% ({{ $recommendationCompletion['completed'] }}/{{ $recommendationCompletion['total'] }})</span>
            </div>
            <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-500 rounded-full transition-all" style="width: {{ $recommendationCompletion['percent'] }}%"></div>
            </div>
        </div>
        @endif
        @if($latestRecommendations->count() > 0)
        <ul class="space-y-2.5 max-h-40 sm:max-h-48 overflow-y-auto">
            @foreach($latestRecommendations as $rec)
            @php $status = $rec->completionStatus(); @endphp
                <li class="flex items-start gap-2.5">
                    <div class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0
                        {{ $rec->priority === 'high' ? 'bg-red-400' : ($rec->priority === 'medium' ? 'bg-amber-400' : 'bg-emerald-400') }}">
                    </div>
                    <div class="flex-1 min-w-0 flex items-center justify-between gap-2">
                        <span class="text-sm text-slate-700 leading-snug">{{ $rec->getTranslatedTitle() }}</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full whitespace-nowrap flex-shrink-0 {{ $status['class'] }}">{{ $status['label'] }}</span>
                    </div>
                </li>
            @endforeach
        </ul>
        @else
        <p class="text-sm text-slate-400">{{ __('Take an assessment to get personalized recommendations.') }}</p>
        @endif
    </div>
</div>

{{-- ── Action Buttons ────────────────────────────────────── --}}
<div class="flex flex-col sm:flex-row gap-3">
    <a href="{{ route('assessments.create') }}" class="btn-primary justify-center sm:justify-start">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        {{ __('New Assessment') }}
    </a>
    <a href="{{ route('assessments.history') }}" class="btn-secondary justify-center sm:justify-start">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        {{ __('View History') }}
    </a>

    {{-- ML Engine status indicator --}}
    <div class="sm:ml-auto flex items-center gap-2 text-xs text-slate-500 mt-2 sm:mt-0">
        <div class="w-2 h-2 rounded-full {{ $mlHealthy ? 'bg-emerald-400' : 'bg-red-400' }} flex-shrink-0"></div>
        <span class="whitespace-nowrap">{{ __('ML Engine') }}: {{ $mlHealthy ? __('Online') : __('Offline') }}</span>
    </div>
</div>

</div>

@endsection

@push('scripts')
<script>
const trendData = @json($trendData);
const riskDist  = @json($riskDist);

if (trendData.length > 0) {
    // Burnout Trend Chart
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendData.map(d => d.date),
            datasets: [{
                label: 'Burnout %',
                data: trendData.map(d => d.probability),
                borderColor: '#4f63d2',
                backgroundColor: 'rgba(79,99,210,0.08)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: trendData.map(d =>
                    d.risk_level === 'Severe' ? '#dc2626' :
                    d.risk_level === 'High' ? '#f97316' :
                    d.risk_level === 'Moderate' ? '#f59e0b' : '#10b981'
                ),
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { min: 0, max: 100, grid: { color: '#f1f5f9' },
                     ticks: { callback: v => v + '%', font: { size: 11 } } },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });
}

if (Object.keys(riskDist).length > 0) {
    const riskColorMap = { Severe: '#dc2626', High: '#f97316', Moderate: '#f59e0b', Low: '#10b981' };
    new Chart(document.getElementById('riskChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(riskDist),
            datasets: [{
                data: Object.values(riskDist),
                backgroundColor: Object.keys(riskDist).map(k => riskColorMap[k] || '#94a3b8'),
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } }
            }
        }
    });
}
</script>
@endpush
