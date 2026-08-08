<x-filament::page>
<div class="space-y-6">

{{-- Search Bar --}}
<div class="mb-6">
    <div class="flex items-center gap-3">
        <div class="flex-1">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search employee by name or email...') }}"
                class="w-full px-4 py-2.5 text-sm border border-gray-200 dark:border-gray-600 rounded-xl
                       bg-white dark:bg-gray-900 text-gray-900 dark:text-white
                       placeholder-gray-400 dark:placeholder-gray-500
                       focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent
                       transition-colors"
            />
        </div>
        @if($search)
        <button
            wire:click="$set('search', '')"
            class="px-3 py-2.5 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-white
                   bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition-colors"
        >
            {{ __('Clear') }}
        </button>
        @endif
    </div>
</div>

{{-- Employee List --}}
<div class="space-y-3">
    @forelse($employees as $employee)
    @php
        $isFocused = $focus !== null && (string) $employee->id === (string) $focus;
    @endphp

    {{-- EMPLOYEE CARD --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden bg-white dark:bg-gray-900 shadow-sm"
         x-data="{ empOpen: {{ $isFocused ? 'true' : 'false' }} }">

        {{-- Employee Header --}}
        <button
            @click="empOpen = !empOpen"
            class="w-full flex items-center justify-between p-4
                   bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700
                   transition-colors text-left"
        >
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center
                            text-primary-600 dark:text-primary-400 font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="font-semibold text-gray-900 dark:text-white text-sm">{{ $employee->name }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $employee->email }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <span class="hidden sm:inline-flex items-center px-2 py-0.5 text-xs font-medium rounded-full
                             bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-600">
                    {{ $employee->assessments->count() }} {{ __('assessments') }}
                </span>
                <svg x-show="!empOpen" class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
                <svg x-show="empOpen" x-cloak class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                </svg>
            </div>
        </button>

        {{-- ASSESSMENT LIST --}}
        <div x-show="empOpen" x-collapse class="border-t border-gray-200 dark:border-gray-700">
            @forelse($employee->assessments as $index => $assessment)
            @php
                $prediction = $assessment->prediction;
                $demo = $employee->demographic;
                $riskLevel = $prediction?->risk_level ?? 'N/A';
                $riskColor = \App\Filament\Pages\BurnoutHistory::riskColor($riskLevel);
                $fv = fn($val) => ($val !== null && $val !== '') ? $val : '—';
                $isLatest = $index === 0;
            @endphp

            {{-- ASSESSMENT ROW with Detail Toggle --}}
            <div class="border-b border-gray-100 dark:border-gray-700 last:border-b-0"
                 x-data="{ showDetail{{ $assessment->id }}: false }">

                {{-- Assessment Header --}}
                <div class="flex items-center justify-between px-4 py-3 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">📋</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ __('Assessment') }} — {{ $assessment->created_at->format('d M Y, H:i') }}
                        </span>
                        @if($prediction)
                        <span class="ml-2 text-xs px-1.5 py-0.5 rounded-full font-bold {{ $riskColor['badge'] }}">{{ __($riskLevel) }}</span>
                        <span class="text-xs font-bold {{ $riskColor['text'] }}">{{ number_format($prediction->burnout_probability, 1) }}%</span>
                        @endif
                        @if($isLatest)
                        <span class="hidden sm:inline text-[10px] px-1.5 py-0.5 rounded-full bg-primary-50 dark:bg-primary-900/20
                                     text-primary-600 dark:text-primary-400 font-medium">{{ __('Latest') }}</span>
                        @endif
                    </div>

                    {{-- View Detail Button --}}
                    <button
                        type="button"
                        @click="showDetail{{ $assessment->id }} = !showDetail{{ $assessment->id }}"
                        class="ml-3 flex-shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg
                               bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300
                               text-xs font-semibold hover:bg-primary-200 dark:hover:bg-primary-900/50
                               transition-colors border border-primary-200 dark:border-primary-800"
                    >
                        <svg x-show="!showDetail{{ $assessment->id }}" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="showDetail{{ $assessment->id }}" x-cloak class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span x-text="showDetail{{ $assessment->id }} ? '{{ __('Hide Detail') }}' : '{{ __('View Detail') }}'"></span>
                    </button>
                </div>

                {{-- ASSESSMENT DETAIL (Expandable) --}}
                <div x-show="showDetail{{ $assessment->id }}"
                     x-collapse
                     class="bg-gray-50 dark:bg-gray-800/50 border-t border-gray-100 dark:border-gray-700 p-4">

                    <div class="space-y-4">

                        {{-- SECTION 1: Assessment Information --}}
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide flex items-center gap-1">
                                    📋 {{ __('Assessment Information') }}
                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Assessment ID') }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">#{{ $assessment->id }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Date') }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $assessment->created_at->format('d M Y, H:i') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Last Updated') }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $assessment->updated_at->format('d M Y, H:i') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Employee') }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $employee->name }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 2: Demographics --}}
                        @if($demo)
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide flex items-center gap-1">
                                    👤 {{ __('Demographics') }}
                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                                    @foreach([
                                        [__('Age'), $fv($demo->age)],
                                        [__('Gender'), $fv($demo->gender)],
                                        [__('Country'), $fv($demo->country)],
                                        [__('Industry'), $fv($demo->industry)],
                                        [__('Job Role'), $fv($demo->job_role)],
                                        [__('Seniority'), $fv($demo->seniority_level)],
                                        [__('Experience'), $fv($demo->experience_years) . ' ' . __('yrs')],
                                        [__('At Company'), $fv($demo->years_at_company) . ' ' . __('yrs')],
                                        [__('Company Size'), $fv($demo->company_size)],
                                        [__('Team Size'), $fv($demo->team_size)],
                                        [__('Work Mode'), $fv($demo->work_mode)],
                                        [__('Therapy Access'), $demo->therapy_access === true ? '✓ ' . __('Yes') : ($demo->therapy_access === false ? '✗ ' . __('No') : '—')],
                                    ] as [$label, $val])
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ $label }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $val }}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- SECTION 3: Assessment Data --}}
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide flex items-center gap-1">
                                    📊 {{ __('Assessment Data') }}
                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                                    @foreach([
                                        [__('Work Hrs/Wk'), $fv($assessment->work_hours_per_week) . 'h'],
                                        [__('Meetings/Day'), $fv($assessment->meetings_per_day)],
                                        [__('Vacation Days'), $fv($assessment->vacation_days_taken)],
                                        [__('Deadline Press'), $fv($assessment->deadline_pressure_score) . '/10'],
                                        [__('Autonomy'), $fv($assessment->autonomy_score) . '/10'],
                                        [__('Job Satisfaction'), $fv($assessment->job_satisfaction) . '/10'],
                                        [__('Manager Support'), $fv($assessment->manager_support) . '/10'],
                                        [__('Work-Life Balance'), $fv($assessment->work_life_balance) . '/10'],
                                        [__('Sleep Hours'), $fv($assessment->sleep_hours) . 'h'],
                                        [__('Exercise Days'), $fv($assessment->physical_activity_days)],
                                        [__('Social Support'), $fv($assessment->social_support_score) . '/10'],
                                        [__('Uses Therapy'), $assessment->uses_therapy === true ? '✓ ' . __('Yes') : ($assessment->uses_therapy === false ? '✗ ' . __('No') : '—')],
                                        [__('Seeks MH Support'), $assessment->seeks_mental_health_support === true ? '✓ ' . __('Yes') : ($assessment->seeks_mental_health_support === false ? '✗ ' . __('No') : '—')],
                                        [__('Job Change Intent'), $assessment->job_change_intention === true ? '✓ ' . __('Yes') : ($assessment->job_change_intention === false ? '✗ ' . __('No') : '—')],
                                        [__('AI Tools Daily'), $assessment->ai_tools_daily === true ? '✓ ' . __('Yes') : ($assessment->ai_tools_daily === false ? '✗ ' . __('No') : '—')],
                                        [__('Stress Score'), $fv($assessment->stress_score) . '/10'],
                                        [__('GAD-7 Score'), $fv($assessment->gad7_score) . '/21'],
                                        [__('PHQ-9 Score'), $fv($assessment->phq9_score) . '/27'],
                                    ] as [$label, $val])
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ $label }}</div>
                                        <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $val }}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 4: Psychological Scores --}}
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide flex items-center gap-1">
                                    🧠 {{ __('Psychological Scores') }}
                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <div class="text-center p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-100 dark:border-blue-800">
                                        <div class="text-[10px] text-blue-600 dark:text-blue-400 uppercase tracking-wide mb-1">{{ __('PHQ-9 Score') }}</div>
                                        <div class="text-2xl font-bold text-blue-700 dark:text-blue-300">
                                            {{ $assessment->phq9_score !== null ? $assessment->phq9_score : 'N/A' }}
                                        </div>
                                        <div class="text-[9px] text-blue-500 dark:text-blue-400 mt-0.5">{{ __('Depression Scale') }}</div>
                                    </div>
                                    <div class="text-center p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-100 dark:border-purple-800">
                                        <div class="text-[10px] text-purple-600 dark:text-purple-400 uppercase tracking-wide mb-1">{{ __('GAD-7 Score') }}</div>
                                        <div class="text-2xl font-bold text-purple-700 dark:text-purple-300">
                                            {{ $assessment->gad7_score !== null ? $assessment->gad7_score : 'N/A' }}
                                        </div>
                                        <div class="text-[9px] text-purple-500 dark:text-purple-400 mt-0.5">{{ __('Anxiety Scale') }}</div>
                                    </div>
                                    <div class="text-center p-3 bg-orange-50 dark:bg-orange-900/20 rounded-lg border border-orange-100 dark:border-orange-800">
                                        <div class="text-[10px] text-orange-600 dark:text-orange-400 uppercase tracking-wide mb-1">{{ __('Stress Score') }}</div>
                                        <div class="text-2xl font-bold text-orange-700 dark:text-orange-300">
                                            {{ $assessment->stress_score !== null ? $assessment->stress_score : 'N/A' }}
                                        </div>
                                        <div class="text-[9px] text-orange-500 dark:text-orange-400 mt-0.5">{{ __('Stress Level') }}</div>
                                    </div>
                                    <div class="text-center p-3 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-100 dark:border-red-800">
                                        <div class="text-[10px] text-red-600 dark:text-red-400 uppercase tracking-wide mb-1">{{ __('Burnout %') }}</div>
                                        <div class="text-2xl font-bold text-red-700 dark:text-red-300">
                                            {{ $prediction ? number_format($prediction->burnout_probability, 1) . '%' : 'N/A' }}
                                        </div>
                                        <div class="text-[9px] text-red-500 dark:text-red-400 mt-0.5">{{ __('Risk Level') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- SECTION 5: Prediction Results --}}
                        @if($prediction)
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wide flex items-center gap-1">
                                    🔮 {{ __('Prediction Results') }}
                                </span>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Risk Level') }}</div>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-sm font-bold {{ $riskColor['badge'] }} mt-1">{{ __($riskLevel) }}</span>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Burnout Probability') }}</div>
                                        <div class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($prediction->burnout_probability, 2) }}%</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Prediction Date') }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white mt-1">{{ $prediction->created_at->format('d M Y, H:i') }}</div>
                                    </div>
                                    <div>
                                        <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide">{{ __('Model Used') }}</div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white mt-1 truncate">{{ $fv($prediction->model_used) }}</div>
                                    </div>
                                </div>

                                @if($prediction->probabilities && is_array($prediction->probabilities))
                                <div class="pt-3 border-t border-gray-200 dark:border-gray-700 mb-4">
                                    <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">{{ __('Probability per Class') }}</div>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        @foreach($prediction->probabilities as $class => $prob)
                                        @php
                                            $barWidth = min(100, (float)$prob);
                                            $displayProb = number_format((float)$prob, 2);
                                            $barClass = match($class) {
                                                'Severe' => 'bg-[#991B1B] dark:bg-red-600',
                                                'High' => 'bg-[#EF4444] dark:bg-red-500',
                                                'Moderate' => 'bg-[#FACC15] dark:bg-yellow-400',
                                                default => 'bg-[#22C55E] dark:bg-green-500',
                                            };
                                            $textClass = match($class) {
                                                'Severe' => 'text-[#991B1B] dark:text-white',
                                                'High' => 'text-[#EF4444] dark:text-white',
                                                'Moderate' => 'text-[#CA8A04] dark:text-yellow-300',
                                                default => 'text-[#15803D] dark:text-green-400',
                                            };
                                        @endphp
                                        <div class="p-2 rounded-lg bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600">
                                            <div class="flex items-center justify-between mb-1">
                                                <span class="text-[10px] font-bold {{ $textClass }}">{{ __($class) }}</span>
                                                <span class="text-xs font-bold text-gray-900 dark:text-white">{{ $displayProb }}%</span>
                                            </div>
                                            <div class="relative h-2 bg-gray-100 dark:bg-gray-600 rounded-full overflow-hidden">
                                                <div class="absolute inset-0 bg-gray-200 dark:bg-gray-500 rounded-full"></div>
                                                <div class="absolute top-0 left-0 h-full rounded-full transition-all duration-300 {{ $barClass }}" style="width: {{ $barWidth }}%"></div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                @if($prediction->top_risk_factors && is_array($prediction->top_risk_factors) && count($prediction->top_risk_factors) > 0)
                                <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                                    <div class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-2">🎯 {{ __('Dominant Risk Factors') }}</div>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($prediction->top_risk_factors as $factor)
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800">
                                            ⚠️ {{ $factor }}
                                        </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        {{-- SECTION 6: Recommendations --}}
                        @if($prediction && $prediction->recommendations->count() > 0)
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden">
                            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                                <span class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide flex items-center gap-1">
                                    💡 {{ __('Recommendations') }} ({{ $prediction->recommendations->count() }})
                                </span>
                            </div>
                            <div class="p-4 space-y-3">
                                @foreach($prediction->recommendations as $rec)
                                @php
                                    $calEvent = $rec->calendarEvent;
                                    $priorityColor = match($rec->priority) {
                                        'high' => ['bg' => 'bg-red-50 dark:bg-red-900/20', 'border' => 'border-red-200 dark:border-red-800', 'text' => 'text-red-700 dark:text-red-300', 'badge' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300'],
                                        'medium' => ['bg' => 'bg-amber-50 dark:bg-amber-900/20', 'border' => 'border-amber-200 dark:border-amber-800', 'text' => 'text-amber-700 dark:text-amber-300', 'badge' => 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300'],
                                        default => ['bg' => 'bg-emerald-50 dark:bg-emerald-900/20', 'border' => 'border-emerald-200 dark:border-emerald-800', 'text' => 'text-emerald-700 dark:text-emerald-300', 'badge' => 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300'],
                                    };
                                    $statusConfig = match($calEvent?->status) {
                                        'completed' => ['label' => '✓ ' . __('Completed'), 'bg' => 'bg-emerald-500', 'text' => 'text-white'],
                                        'synced' => ['label' => '🔵 ' . __('Scheduled'), 'bg' => 'bg-blue-500', 'text' => 'text-white'],
                                        default => ['label' => '🟡 ' . __('Pending'), 'bg' => 'bg-amber-500', 'text' => 'text-gray-900'],
                                    };
                                @endphp

                                <div class="rounded-lg border {{ $priorityColor['border'] }} p-4 {{ $priorityColor['bg'] }}">
                                    <div class="flex items-start gap-2 mb-2">
                                        <span class="text-lg flex-shrink-0">{{ $rec->categoryIcon() }}</span>
                                        <div class="flex-1">
                                            <h4 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $rec->getTranslatedTitle() }}</h4>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $priorityColor['badge'] }}">
                                                {{ __('Priority') }}: {{ __(ucfirst($rec->priority ?? 'normal')) }}
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-3">{{ $rec->getTranslatedDescription() }}</p>

                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-semibold {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }}">
                                            {{ $statusConfig['label'] }}
                                        </span>

                                        @if($calEvent)
                                            @if($calEvent->event_date)
                                            <span class="inline-flex items-center gap-1 text-xs text-gray-600 dark:text-gray-400">
                                                📅 {{ $calEvent->event_date->format('d M Y, H:i') }}
                                            </span>
                                            @endif
                                            @if($calEvent->status === 'completed' && $calEvent->updated_at)
                                            <span class="inline-flex items-center gap-1 text-xs text-emerald-600 dark:text-emerald-400">
                                                ✅ {{ __('Completed') }}: {{ $calEvent->updated_at->format('d M Y') }}
                                            </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                            📋 {{ __('Not scheduled in Google Calendar') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @elseif(!$prediction)
                        <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-4 text-center bg-white dark:bg-gray-800">
                            <span class="text-sm text-gray-400 dark:text-gray-500">⚠️ {{ __('No prediction available for this assessment.') }}</span>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
            @empty
            <div class="p-4 text-center text-xs text-gray-400 dark:text-gray-500">
                {{ __('No assessments found for this employee.') }}
            </div>
            @endforelse
        </div>
    </div>
    @empty
    <div class="rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-900 p-12 text-center">
        <span class="text-5xl block mb-3">📋</span>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1">{{ __('No Employees Found') }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">
            @if($search)
                {{ __('No employees match') }} "{{ $search }}". {{ __('Try a different search.') }}
            @else
                {{ __('No employees with assessment history found.') }}
            @endif
        </p>
    </div>
    @endforelse
</div>

</div>

<style>
    [x-cloak] { display: none !important; }
</style>

</x-filament::page>
