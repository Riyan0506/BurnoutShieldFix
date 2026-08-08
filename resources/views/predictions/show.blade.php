@extends('layouts.app')
@section('title', __('Prediction Result'))
@section('page-title', __('Assessment Result'))
@section('page-subtitle', __('AI-powered burnout risk analysis'))

@section('content')

@php
    // Per project spec: Low=#22C55E, Moderate=#FACC15, High=#EF4444, Severe=#991B1B
    $riskColor = match($prediction->risk_level) {
        'Severe'   => ['bg' => 'bg-red-50', 'border' => 'border-red-300', 'text' => 'text-[#991B1B]', 'badge' => 'bg-[#991B1B] text-white', 'hex' => '#991B1B'],
        'High'     => ['bg' => 'bg-red-50', 'border' => 'border-red-200', 'text' => 'text-[#EF4444]', 'badge' => 'bg-[#EF4444] text-white', 'hex' => '#EF4444'],
        'Moderate' => ['bg' => 'bg-amber-50', 'border' => 'border-yellow-200', 'text' => 'text-[#CA8A04]', 'badge' => 'bg-[#FACC15] text-gray-900', 'hex' => '#FACC15'],
        default    => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-200', 'text' => 'text-[#15803D]', 'badge' => 'bg-[#22C55E] text-white', 'hex' => '#22C55E'],
    };
    $riskIcon = match($prediction->risk_level) {
        'Severe' => '🆘', 'High' => '🚨', 'Moderate' => '⚠️', default => '✅'
    };

    // Pre-serialize JS data as JSON strings (safe for use in script block)
    $probDataJson   = json_encode($orderedProbabilities);
    $importDataJson = json_encode($featureImportance);
    $riskHexVal     = $riskColor['hex'];
    $burnoutProbVal = $prediction->burnout_probability;
@endphp

{{-- Risk Summary Card --}}
<div class="card p-4 sm:p-6 lg:p-8 mb-4 sm:mb-6 {{ $riskColor['bg'] }} {{ $riskColor['border'] }} border-2">
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 lg:gap-6">
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-3 mb-2">
                <span class="text-3xl sm:text-4xl">{{ $riskIcon }}</span>
                <div>
                    <p class="text-xs sm:text-sm font-medium text-slate-600">{{ __('Burnout Risk Level') }}</p>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold {{ $riskColor['text'] }}">{{ \App\Support\BurnoutFeatures::translateRiskLevel($prediction->risk_level) }}</h2>
                </div>
            </div>
            <p class="text-slate-600 text-xs sm:text-sm mt-2 sm:mt-3 max-w-xl">
                @if($prediction->risk_level === 'Severe')
                    {{ __('Your assessment indicates a') }} <strong>{{ __('severe burnout risk') }}</strong>. {{ __('Immediate action and professional support are strongly recommended. Please review the personalized recommendations below and consider speaking with a professional as soon as possible.') }}
                @elseif($prediction->risk_level === 'High')
                    {{ __('Your assessment indicates a') }} <strong>{{ __('high burnout risk') }}</strong>. {{ __('Timely action is recommended. Please review the personalized recommendations below and consider speaking with a professional.') }}
                @elseif($prediction->risk_level === 'Moderate')
                    {{ __('Your assessment indicates a') }} <strong>{{ __('moderate burnout risk') }}</strong>. {{ __('Some lifestyle adjustments are recommended to prevent escalation. Review the recommendations below.') }}
                @else
                    {{ __('Your assessment indicates a') }} <strong>{{ __('low burnout risk') }}</strong>. {{ __('Keep maintaining your current healthy habits! The recommendations below can help you stay well.') }}
                @endif
            </p>
            <div class="flex flex-wrap items-center gap-3 sm:gap-4 mt-3 sm:mt-4 text-xs sm:text-sm text-slate-500">
                <span>📅 {{ $prediction->created_at->format('d M Y, H:i') }}</span>
                <span>🤖 {{ $prediction->model_used }}</span>
            </div>
        </div>
        <div class="flex-shrink-0 text-center w-full lg:w-auto flex lg:block justify-center">
            <div class="relative w-44 h-44 sm:w-48 sm:h-48 lg:w-52 lg:h-52">
                <canvas id="gaugeChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-5 mb-4 sm:mb-6">
    <div class="card p-4 sm:p-5 overflow-hidden">
        <h3 class="text-sm font-semibold text-slate-800 mb-3 sm:mb-4">📊 {{ __('Risk Probabilities') }}</h3>
        <div class="w-full h-48 sm:h-56 lg:h-64"><canvas id="probChart"></canvas></div>
    </div>
    <div class="card p-4 sm:p-5 overflow-hidden">
        <h3 class="text-sm font-semibold text-slate-800 mb-3 sm:mb-4">📈 {{ __('Top Risk Factors') }}</h3>
        @if($featureImportance->count() > 0)
        <div class="w-full h-48 sm:h-56 lg:h-64"><canvas id="importanceChart"></canvas></div>
        @else
        <div class="h-48 sm:h-56 lg:h-64 flex items-center justify-center">
            <p class="text-sm text-slate-400">{{ __('Feature importance not available for this model.') }}</p>
        </div>
        @endif
    </div>
</div>

{{-- AI Recommendations --}}
<div class="card p-4 sm:p-6 mb-4 sm:mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 sm:mb-5 gap-3">
        <div>
            <h3 class="font-semibold text-slate-800 text-sm sm:text-base">💡 {{ __('AI-Powered Recommendations') }}</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ __('Personalized advice based on your assessment data') }}</p>
        </div>
        @if(Auth::user()->hasCalendarConnected())
        <span class="text-xs text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200 flex-shrink-0">
            🗓 {{ __('Calendar connected') }}
        </span>
        @endif
    </div>

    @if($prediction->recommendations->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach($prediction->recommendations->load('calendarEvent') as $rec)
        @php $calEvent = $rec->calendarEvent; @endphp
        <div class="border border-slate-200 rounded-xl p-4 hover:shadow-sm transition-shadow">
            <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                <div class="flex items-center gap-2">
                    <span class="text-base sm:text-lg">{{ $rec->categoryIcon() }}</span>
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full
                        {{ $rec->priority === 'high' ? 'bg-red-100 text-red-700' : ($rec->priority === 'medium' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">
                        {{ __(ucfirst($rec->priority)) }}
                    </span>
                </div>
                <span class="text-xs text-slate-400 capitalize bg-slate-100 px-2 py-0.5 rounded-full">{{ $rec->category }}</span>
            </div>
            <h4 class="text-sm font-semibold text-slate-800 mb-1.5">{{ $rec->getTranslatedTitle() }}</h4>
            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">{{ $rec->getTranslatedDescription() }}</p>

            @if($calEvent)
            <div class="mt-3 p-3 bg-emerald-50 border border-emerald-200 rounded-lg">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-sm">✅</span>
                    <span class="text-xs font-semibold text-emerald-700">{{ __('Already added to Google Calendar') }}</span>
                </div>
                <div class="text-xs text-slate-600">
                    {{ __('Scheduled:') }} <span class="font-medium">{{ $calEvent->event_date->format('d F Y, H:i') }}</span>
                </div>
                @if($calEvent->status !== 'completed')
                <div class="mt-2 flex gap-2">
                    <a href="{{ route('calendar.index') }}" class="text-xs border border-emerald-300 text-emerald-700 px-2.5 py-1 rounded-lg hover:bg-emerald-50 transition-colors">
                        📅 {{ __('View in Calendar') }}
                    </a>
                </div>
                @else
                <div class="mt-2">
                    <span class="text-xs inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-medium">✅ {{ __('Completed') }}</span>
                </div>
                @endif
            </div>
            @elseif(Auth::user()->hasCalendarConnected())
            <form method="POST" action="{{ route('calendar.sync') }}" class="mt-3">
                @csrf
                <input type="hidden" name="recommendation_id" value="{{ $rec->id }}">
                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="datetime-local" name="event_date" min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                        class="flex-1 text-xs border border-slate-300 rounded-lg px-2 py-1.5 sm:py-2 focus:outline-none focus:ring-1 focus:ring-primary-500 w-full sm:w-auto">
                    <button type="submit" class="text-xs bg-primary-600 text-white px-3 py-1.5 sm:py-2 rounded-lg hover:bg-primary-700 whitespace-nowrap">
                        📅 {{ __('Add') }}
                    </button>
                </div>
            </form>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <p class="text-sm text-slate-400">{{ __('No recommendations generated yet.') }}</p>
    @endif

    @if(!Auth::user()->hasCalendarConnected())
    <div class="mt-4 p-3 bg-slate-50 border border-slate-200 rounded-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
        <div class="text-sm text-slate-600">🗓 {{ __('Connect Google Calendar to schedule these recommendations as reminders') }}</div>
        <a href="{{ route('calendar.connect') }}" class="btn-secondary text-xs py-1.5 px-3 flex-shrink-0 w-full sm:w-auto text-center justify-center">
            {{ __('Connect Calendar') }}
        </a>
    </div>
    @endif
</div>

{{-- Assessment Details --}}
<div class="card p-4 sm:p-6 mb-4 sm:mb-6">
    <h3 class="font-semibold text-slate-800 mb-4 text-sm sm:text-base">📋 {{ __('Assessment Details') }}</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 text-sm">
        @php $a = $prediction->assessment; @endphp
        @foreach([
            [__('Work Hours/Week'), $a->work_hours_per_week . ' hrs'],
            [__('Meetings/Day'), $a->meetings_per_day],
            [__('Vacation Days'), $a->vacation_days_taken],
            [__('Stress Score'), $a->stress_score . '/10'],
            [__('GAD-7 Score'), $a->gad7_score . '/21'],
            [__('PHQ-9 Score'), $a->phq9_score . '/27'],
            [__('Sleep Hours/Night'), $a->sleep_hours . 'h'],
            [__('Job Satisfaction'), $a->job_satisfaction . '/10'],
            [__('Work-Life Balance'), $a->work_life_balance . '/10'],
            [__('Manager Support'), $a->manager_support . '/10'],
            [__('Autonomy Score'), $a->autonomy_score . '/10'],
            [__('Exercise Days/Week'), $a->physical_activity_days],
        ] as [$label, $val])
        <div class="bg-slate-50 rounded-lg p-2 sm:p-3">
            <div class="text-xs text-slate-500 mb-0.5 truncate">{{ $label }}</div>
            <div class="font-semibold text-slate-800 truncate">{{ $val }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- Actions --}}
<div class="flex flex-col sm:flex-row gap-3">
    <a href="{{ route('assessments.create') }}" class="btn-primary justify-center sm:justify-start">🔄 {{ __('Take New Assessment') }}</a>
    <a href="{{ route('assessments.history') }}" class="btn-secondary justify-center sm:justify-start">📋 {{ __('View History') }}</a>
    <a href="{{ route('dashboard') }}" class="btn-secondary justify-center sm:justify-start">🏠 {{ __('Dashboard') }}</a>
</div>

@endsection

@php
// Chart config - using raw output to avoid double-encoding
$chartConfig = json_encode([
    'riskHex'      => $riskHexVal,
    'burnoutProb'  => $burnoutProbVal,
    'probData'     => $orderedProbabilities,
    'importData'   => $featureImportance,
    'chartBgGray'  => 'rgb(241,245,249)',
    'colorPrimary' => '#4f63d2',
    'riskColors'   => [
        'Severe'   => '#991B1B',
        'High'     => '#EF4444',
        'Moderate' => '#FACC15',
        'Low'      => '#22C55E',
    ],
]);
@endphp

<script>
    window.PredictionChartConfig = {!! $chartConfig !!};
</script>

<script>
(function () {
    'use strict';
    
    function initCharts() {
        if (typeof window.PredictionChartConfig === 'undefined') {
            console.error('PredictionChartConfig not found');
            return;
        }
        
        var cfg = window.PredictionChartConfig;
        console.log('Chart config loaded:', cfg);
        
        // Check if Chart.js is available
        if (typeof Chart === 'undefined') {
            console.error('Chart.js is not loaded!');
            return;
        }
        console.log('Chart.js version:', Chart.version);
        
        // Gauge Chart with centered text plugin
        var gaugeCanvas = document.getElementById('gaugeChart');
        if (gaugeCanvas) {
            // Custom plugin to draw text in center of doughnut
            var gaugeTextPlugin = {
                id: 'gaugeText',
                afterDatasetsDraw: function(chart) {
                    var ctx = chart.ctx;
                    var chartArea = chart.chartArea;
                    var centerX = (chartArea.left + chartArea.right) / 2;
                    var centerY = (chartArea.top + chartArea.bottom) / 2;
                    
                    // Draw percentage
                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    
                    // Font size responsive
                    var fontSize = chart.width < 300 ? 24 : 32;
                    ctx.font = 'bold ' + fontSize + 'px Inter, sans-serif';
                    ctx.fillStyle = cfg.riskHex;
                    ctx.fillText(cfg.burnoutProb.toFixed(1) + '%', centerX, centerY - 8);
                    
                    // Draw label below
                    ctx.font = '12px Inter, sans-serif';
                    ctx.fillStyle = '#64748b';
                    ctx.fillText('Burnout Prob.', centerX, centerY + 14);
                    
                    ctx.restore();
                }
            };
            
            new Chart(gaugeCanvas, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [cfg.burnoutProb, 100 - cfg.burnoutProb],
                        backgroundColor: [cfg.riskHex, cfg.chartBgGray],
                        borderWidth: 0,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '80%',
                    rotation: -90,
                    circumference: 180,
                    plugins: { 
                        legend: { display: false }, 
                        tooltip: { enabled: false },
                        gaugeText: true
                    },
                },
                plugins: [gaugeTextPlugin]
            });
            console.log('Gauge chart created');
        }
        
        // Probabilities Bar Chart - ORDER: Low → Moderate → High → Severe
        var probCanvas = document.getElementById('probChart');
        if (probCanvas && cfg.probData && cfg.probData.length > 0) {
            new Chart(probCanvas, {
                type: 'bar',
                data: {
                    labels: cfg.probData.map(function (d) { return d.label; }),
                    datasets: [{
                        label: 'Probability %',
                        data: cfg.probData.map(function (d) { return d.value; }),
                        backgroundColor: cfg.probData.map(function (d) { return cfg.riskColors[d.label] || '#6B7280'; }),
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: { callback: function (v) { return v + '%'; }, font: { size: 11 } },
                            grid: { color: cfg.chartBgGray }
                        },
                        x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                    }
                }
            });
            console.log('Probability chart created with data:', cfg.probData);
        }
        
        // Feature Importance Bar Chart
        var impCanvas = document.getElementById('importanceChart');
        if (impCanvas && cfg.importData && cfg.importData.length > 0) {
            new Chart(impCanvas, {
                type: 'bar',
                data: {
                    labels: cfg.importData.map(function (d) { return d.feature; }),
                    datasets: [{
                        data: cfg.importData.map(function (d) { return d.value; }),
                        backgroundColor: cfg.colorPrimary,
                        borderRadius: 4,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            ticks: { callback: function (v) { return v + '%'; }, font: { size: 10 } },
                            grid: { color: cfg.chartBgGray }
                        },
                        y: { ticks: { font: { size: 10 } }, grid: { display: false } }
                    }
                }
            });
            console.log('Feature importance chart created');
        }
    }
    
    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCharts);
    } else {
        initCharts();
    }
})();
</script>
