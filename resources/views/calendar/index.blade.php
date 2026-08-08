@extends('layouts.app')
@section('title', __('Google Calendar'))
@section('page-title', __('Google Calendar'))
@section('page-subtitle', __('Sync your wellness reminders to Google Calendar'))

@section('content')

{{-- Alpine.js Collapse Plugin Registration (inline for compatibility) --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.directive('collapse', (el, { expression }, { effect, evaluateLater }) => {
            let show = evaluateLater(expression || 'false');

            const toggleHeight = () => {
                if (el.style.maxHeight && el.style.maxHeight !== '0px') {
                    el.style.maxHeight = '0px';
                    el.style.overflow = 'hidden';
                    el.style.opacity = '0';
                } else {
                    el.style.maxHeight = el.scrollHeight + 'px';
                    el.style.overflow = 'hidden';
                    el.style.opacity = '1';
                }
            };

            effect(() => {
                show(value => {
                    if (value) {
                        el.style.maxHeight = el.scrollHeight + 'px';
                        el.style.overflow = 'hidden';
                        el.style.opacity = '1';
                    } else {
                        el.style.maxHeight = '0px';
                        el.style.overflow = 'hidden';
                        el.style.opacity = '0';
                    }
                });
            });
        });
    });
</script>

{{-- Connection Status --}}
<div class="card p-4 sm:p-6 mb-4 sm:mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-xl flex items-center justify-center text-xl sm:text-2xl flex-shrink-0">📅</div>
            <div class="min-w-0">
                <h3 class="font-semibold text-slate-800 text-sm sm:text-base">{{ __('Google Calendar Integration') }}</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    @if($user->hasCalendarConnected())
                        <span class="text-emerald-600 font-medium">✅ {{ __('Connected') }}</span> — {{ __('Your calendar is synced') }}
                    @else
                        <span class="text-slate-400">{{ __('Not connected') }}</span> — {{ __('Connect to sync recommendations as reminders') }}
                    @endif
                </p>
            </div>
        </div>
        @if($user->hasCalendarConnected())
        <form method="POST" action="{{ route('calendar.disconnect') }}"
              onsubmit="return confirm('{{ __('Disconnect Google Calendar?') }}')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-secondary text-red-600 border-red-200 hover:bg-red-50 text-xs sm:text-sm py-1.5 px-3 w-full sm:w-auto text-center justify-center">
                {{ __('Disconnect') }}
            </button>
        </form>
        @else
        <a href="{{ route('calendar.connect') }}" class="btn-primary w-full sm:w-auto text-center justify-center text-sm">
            🔗 {{ __('Connect Google Calendar') }}
        </a>
        @endif
    </div>
</div>

@if($user->hasCalendarConnected())
{{-- Recommendation History --}}
<div class="card overflow-hidden">
    <div class="p-4 sm:p-5 border-b border-slate-200">
        <h3 class="font-semibold text-slate-800 text-sm sm:text-base">{{ __('Recommendation History') }}</h3>
        <p class="text-xs text-slate-500 mt-0.5">{{ __('Grouped by assessment. Click "Show Recommendations" to view details') }}</p>
    </div>

    @php
        $assessments = \App\Models\Assessment::where('user_id', $user->id)
            ->with(['prediction.recommendations.calendarEvent'])
            ->latest()
            ->get()
            ->filter(function ($a) {
                return $a->prediction && $a->prediction->recommendations->count() > 0;
            });
    @endphp

    <div class="divide-y divide-slate-100">
        @forelse($assessments as $assessment)
        @php
            $prediction = $assessment->prediction;
            $riskLevel = $prediction->risk_level;
            $riskColor = match($riskLevel) {
                'Severe' => ['badge' => 'bg-[#991B1B] text-white', 'bg' => 'bg-red-50', 'text' => 'text-[#991B1B]', 'border' => 'border-red-200'],
                'High' => ['badge' => 'bg-[#EF4444] text-white', 'bg' => 'bg-red-50', 'text' => 'text-[#EF4444]', 'border' => 'border-red-200'],
                'Moderate' => ['badge' => 'bg-[#FACC15] text-slate-900', 'bg' => 'bg-amber-50', 'text' => 'text-[#CA8A04]', 'border' => 'border-yellow-200'],
                default => ['badge' => 'bg-[#22C55E] text-white', 'bg' => 'bg-emerald-50', 'text' => 'text-[#15803D]', 'border' => 'border-emerald-200'],
            };
            $recCount = $prediction->recommendations->count();
            $recCompletedCount = $prediction->recommendations->filter(fn($r) => $r->calendarEvent && $r->calendarEvent->status === 'completed')->count();
            $recCompletionPercent = $recCount > 0 ? round(($recCompletedCount / $recCount) * 100) : 0;
        @endphp

        {{-- Each assessment is its own Alpine component with its own state --}}
        <div x-data="{ open: false }">
            <div class="p-4 sm:p-5">
                {{-- Assessment Header + Show/Hide Button --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-base flex-shrink-0">📄</span>
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-slate-800">{{ __('Assessment') }}</div>
                            <div class="text-xs text-slate-500">{{ $assessment->created_at->format('d F Y') }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0 w-full sm:w-auto flex-wrap">
                        <span class="text-xs px-2 py-1 rounded-full font-bold {{ $riskColor['badge'] }}">{{ \App\Support\BurnoutFeatures::translateRiskLevel($riskLevel) }}</span>
                        <span class="text-xs font-bold {{ $riskColor['text'] }}">{{ number_format($prediction->burnout_probability, 1) }}%</span>
                        <span class="text-xs px-2 py-1 rounded-full font-bold {{ $recCompletionPercent == 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}"
                              title="{{ __('Recommendations completed') }}">
                            ✅ {{ $recCompletionPercent }}% ({{ $recCompletedCount }}/{{ $recCount }})
                        </span>
                    </div>
                </div>

                {{-- Completion progress bar --}}
                <div class="mt-2.5 w-full h-1.5 bg-slate-100 rounded-full overflow-hidden max-w-xs">
                    <div class="h-full bg-emerald-500 rounded-full transition-all" style="width: {{ $recCompletionPercent }}%"></div>
                </div>

                {{-- Show / Hide Recommendations Button - dengan unique ID per assessment --}}
                <button
                    type="button"
                    @click="open = !open"
                    class="mt-3 inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 border border-primary-200 transition-colors cursor-pointer"
                >
                    <span x-text="open ? '{{ __('Hide Recommendations') }}' : '{{ __('Show Recommendations') }}'"></span>
                </button>

                <div x-show="open"
                     x-transition:enter="transition-all duration-300 ease-out"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition-all duration-200 ease-in"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     x-cloak
                     class="mt-3 ml-4 sm:ml-6 pl-3 sm:pl-4 border-l-2 {{ $riskColor['border'] }} space-y-2">
                    @foreach($prediction->recommendations as $rec)
                    @php $calEvent = $rec->calendarEvent; @endphp
                    <div class="p-3 {{ $riskColor['bg'] }} rounded-lg border {{ $riskColor['border'] }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span>{{ $rec->categoryIcon() }}</span>
                                    <span class="text-sm font-medium text-slate-800">{{ $rec->getTranslatedTitle() }}</span>
                                </div>
                                <p class="text-xs text-slate-600 line-clamp-2">{{ $rec->getTranslatedDescription() }}</p>

                                @if($calEvent)
                                    @php
                                        $statusConfig = match($calEvent->status) {
                                            'completed' => ['label' => '✓ ' . __('Completed'), 'class' => 'bg-emerald-500 text-white'],
                                            'synced' => ['label' => '🔵 ' . __('Scheduled'), 'class' => 'bg-blue-500 text-white'],
                                            default => ['label' => '🟡 ' . __('Pending'), 'class' => 'bg-amber-500 text-slate-900'],
                                        };
                                    @endphp
                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $statusConfig['class'] }}">{{ $statusConfig['label'] }}</span>
                                        @if($calEvent->event_date)
                                        <span class="text-xs text-slate-500">📅 {{ $calEvent->event_date->format('d F Y, H:i') }}</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 text-[11px] text-slate-500">
                                        {{ __('Google Calendar Status:') }} <span class="font-semibold">{{ ucfirst($calEvent->status) }}</span>
                                        @if($calEvent->status === 'completed' && $calEvent->updated_at)
                                            <span class="ml-2">• {{ __('Completed:') }} {{ $calEvent->updated_at->format('d M Y') }}</span>
                                        @endif
                                    </div>
                                    @if($calEvent->status !== 'completed')
                                    <form method="POST" action="{{ route('calendar.complete') }}" class="mt-2">
                                        @csrf
                                        <input type="hidden" name="event_id" value="{{ $calEvent->id }}">
                                        <button type="submit" class="text-xs bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1.5 rounded-lg transition-colors">
                                            ✅ {{ __('Mark as Completed') }}
                                        </button>
                                    </form>
                                    @endif
                                @else
                                    <div class="mt-2 flex flex-wrap items-center gap-2">
                                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-amber-500 text-slate-900">🟡 {{ __('Pending') }}</span>
                                        <span class="text-xs text-slate-500">{{ __('Not scheduled yet') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-slate-400">
            <span class="text-4xl block mb-2">📅</span>
            <span class="text-sm">{{ __('No recommendations synced yet.') }}</span>
            <p class="text-xs text-slate-400 mt-1">{{ __('Take an assessment and sync recommendations to see them here.') }}</p>
            <a href="{{ route('assessments.create') }}" class="text-primary-600 hover:underline text-sm block mt-2">{{ __('Take Assessment') }}</a>
        </div>
        @endforelse
    </div>
</div>
@else
<div class="card p-6 sm:p-8 text-center text-slate-400">
    <span class="text-4xl sm:text-5xl block mb-3">📅</span>
    <h3 class="text-base sm:text-lg font-medium text-slate-600 mb-1">{{ __('Connect Google Calendar') }}</h3>
    <p class="text-xs sm:text-sm">{{ __('After connecting, you can sync your wellness recommendations as calendar reminders.') }}</p>
</div>
@endif

@endsection
