@extends('layouts.app')
@section('title', __('New Assessment'))
@section('page-title', __('Burnout Assessment'))
@section('page-subtitle', __('Complete all sections for accurate prediction'))

@section('content')

{{-- Max-width container keeps the form comfortable on Full HD --}}
<div class="bs-form-wrap">

{{-- Hero Banner --}}
<div class="bg-gradient-to-r from-primary-600 to-purple-600 rounded-xl sm:rounded-2xl p-4 sm:p-6 mb-5">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex-1 min-w-0">
            <h2 class="text-lg sm:text-xl font-bold text-white mb-1">🧠 {{ __('Burnout Risk Assessment') }}</h2>
            <p class="text-blue-100 text-xs sm:text-sm">{{ __('Fill in your information below. Our Logistic Regression model will analyze your data and provide personalized recommendations.') }}</p>
        </div>
        <div class="bg-white/20 backdrop-blur rounded-xl p-3 sm:p-4 text-center text-white flex-shrink-0 w-full sm:w-auto">
            <div class="text-xl sm:text-2xl mb-1">🎯</div>
            <div class="text-xs sm:text-sm font-semibold">33 {{ __('Features') }}</div>
        </div>
    </div>
</div>

{{-- ── PROGRESS BAR ─────────────────────────────────────── --}}
<div id="progressWrap" class="mb-5">
    <div class="flex items-center justify-between mb-2">
        <span class="text-xs sm:text-sm font-semibold text-slate-700">
            {{ __('Step') }} <span id="stepDisplay">1</span> {{ __('of') }} 4
        </span>
        <span class="text-xs sm:text-sm font-semibold text-primary-600">
            <span id="percentDisplay">25</span>%
        </span>
    </div>
    <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
        <div id="progressBar" class="h-full bg-gradient-to-r from-primary-500 to-primary-600 rounded-full transition-all duration-500 ease-out" style="width: 25%"></div>
    </div>
    {{-- Step indicators --}}
    <div class="flex items-center justify-between mt-2 px-0.5">
        @for($i = 1; $i <= 4; $i++)
        <div class="flex items-center {{ $i < 4 ? 'flex-1' : '' }}">
            <div id="stepDot{{ $i }}" class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 {{ $i === 1 ? 'bg-primary-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                {{ $i }}
            </div>
            @if($i < 4)
            <div id="stepLine{{ $i }}" class="flex-1 h-0.5 mx-1 transition-all duration-300 bg-slate-200"></div>
            @endif
        </div>
        @endfor
    </div>
</div>

@if($errors->any())
<div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600">
    <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
</div>
@endif

{{-- ── FORM ─────────────────────────────────────────────── --}}
<form method="POST" action="{{ route('assessments.store') }}" id="assessmentForm">
@csrf

{{-- Validation error container (client-side) --}}
<div id="validationError" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-600 hidden"></div>

{{-- ══════════════════════════════════════════════════════════
     STEP 1: Demographic & Career Data
     ══════════════════════════════════════════════════════════ --}}
<div class="step-card" data-step="1">
    <div class="card p-5 sm:p-6">
        <div class="bs-section-header mb-5">
            <span class="bs-section-number">01</span>
            <span class="bs-section-icon">👤</span>
            <div class="flex-1 min-w-0">
                <h3 class="bs-section-title">{{ __('Demographic & Career Data') }}</h3>
                <p class="bs-section-subtitle">{{ __('From your profile — 13 features') }}</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
            @foreach([
                [__('Age'), $user->demographic?->age, __('Your age in years. Age can influence resilience and how burnout risk develops over time.')],
                [__('Gender'), $user->demographic?->gender, __('Your gender, used as a demographic factor in the burnout prediction model.')],
                [__('Country'), $user->demographic?->country, __('The country you currently work in.')],
                [__('Job Role'), $user->demographic?->job_role, __('Your current job title or role.')],
                [__('Seniority Level'), $user->demographic?->seniority_level, __('Your career level, e.g. Junior, Mid, Senior, or Lead.')],
                [__('Years of Experience'), $user->demographic?->experience_years, __('Total years of professional work experience.')],
                [__('Years at Company'), $user->demographic?->years_at_company, __('How long you have worked at your current company.')],
                [__('Company Size'), $user->demographic?->company_size, __('The approximate number of employees at your company.')],
                [__('Industry'), $user->demographic?->industry, __('The industry sector your company operates in.')],
                [__('Work Mode'), $user->demographic?->work_mode, __('Whether you work Remote, Hybrid, or On-site.')],
                [__('Salary in USD'), $user->demographic?->salary_usd, __('Your monthly salary converted to US Dollars.')],
                [__('Team Size'), $user->demographic?->team_size, __('The number of people on your immediate team.')],
                [__('Therapy Access'), $user->demographic?->therapy_access ? __('Yes') : __('No'), __('Whether your workplace or insurance provides access to therapy/counseling.')],
            ] as [$label, $val, $tip])
            <div class="bs-field-static">
                <label class="bs-label">{{ $label }}</label>
                <p class="text-[11px] text-slate-500 mb-1">{{ $tip }}</p>
                <div class="bs-input-static">{{ $val ?? '—' }}</div>
            </div>
            @endforeach
        </div>
        <p class="text-xs text-slate-400 mt-4">
            {{ __('Need to update your data?') }}
            <a href="{{ route('profile.edit') }}" class="text-primary-600 hover:underline font-medium">{{ __('Edit your profile') }}</a>
        </p>
    </div>

    {{-- Navigation --}}
    <div class="flex justify-end mt-5">
        <button type="button" class="btn-next inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg transition-colors" data-next="2">
            {{ __('Next') }} →
        </button>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     STEP 2: Work Data
     ══════════════════════════════════════════════════════════ --}}
<div class="step-card hidden" data-step="2">
    <div class="card p-5 sm:p-6">
        <div class="bs-section-header mb-5">
            <span class="bs-section-number">02</span>
            <span class="bs-section-icon">💼</span>
            <div class="flex-1 min-w-0">
                <h3 class="bs-section-title">{{ __('Work Data') }}</h3>
                <p class="bs-section-subtitle">{{ __('Details about your current work conditions') }}</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-5">
            <div class="bs-field">
                <x-slider name="work_hours_per_week" label="{{ __('Work Hours per Week') }}" min="10" max="100" unit=" hrs" :tooltip="__('The average number of hours you work in a typical week, including overtime.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="meetings_per_day" label="{{ __('Meetings per Day') }}" min="0" max="15" :tooltip="__('The average number of meetings or calls you attend per day.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="autonomy_score" label="{{ __('Autonomy Score') }}" min="1" max="10" step="0.5" suffix="/10" hint="{{ __('Your level of independence in how you do your work') }}" :tooltip="__('How much freedom you have to decide how, when, and where you do your work. 1 = very little autonomy, 10 = full autonomy.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="deadline_pressure_score" label="{{ __('Deadline Pressure Score') }}" min="1" max="10" step="0.5" suffix="/10" :tooltip="__('How much pressure you feel from deadlines. 1 = very little pressure, 10 = extreme pressure.')"/>
            </div>
            <div class="bs-field">
                <label class="bs-label" for="vacation_days_taken">
                    {{ __('Vacation Days Taken') }}
                </label>
                <p class="text-[12px] text-slate-500 mb-1">{{ __('The number of paid vacation/leave days you have taken in the past 12 months.') }}</p>
                <input type="number" id="vacation_days_taken" name="vacation_days_taken"
                    value="{{ old('vacation_days_taken', 0) }}" min="0" max="60"
                    class="bs-input">
            </div>
            <div class="bs-field hidden md:block" aria-hidden="true"></div>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="flex items-center justify-between mt-5">
        <button type="button" class="btn-back inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-white border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition-colors" data-prev="1">
            ← {{ __('Back') }}
        </button>
        <button type="button" class="btn-next inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg transition-colors" data-next="3">
            {{ __('Next') }} →
        </button>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     STEP 3: Wellness & Lifestyle
     ══════════════════════════════════════════════════════════ --}}
<div class="step-card hidden" data-step="3">
    <div class="card p-5 sm:p-6">
        <div class="bs-section-header mb-5">
            <span class="bs-section-number">03</span>
            <span class="bs-section-icon">🌿</span>
            <div class="flex-1 min-w-0">
                <h3 class="bs-section-title">{{ __('Wellness & Lifestyle') }}</h3>
                <p class="bs-section-subtitle">{{ __('Information about your wellbeing & lifestyle') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-5">
            <div class="bs-field">
                <x-slider name="job_satisfaction" label="{{ __('Job Satisfaction Score') }}" min="1" max="10" suffix="/10" :tooltip="__('How satisfied you feel with your current job overall. 1 = very unsatisfied, 10 = very satisfied.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="manager_support" label="{{ __('Manager Support Score') }}" min="1" max="10" suffix="/10" :tooltip="__('How supported you feel by your direct manager/supervisor. 1 = no support, 10 = fully supportive.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="work_life_balance" label="{{ __('Work-Life Balance Score') }}" min="1" max="10" suffix="/10" :tooltip="__('How well you can balance your work responsibilities with your personal life. 1 = very poor balance, 10 = excellent balance.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="social_support_score" label="{{ __('Social Support Score') }}" min="1" max="10" suffix="/10" :tooltip="__('How much support you receive from friends, family, or colleagues outside of formal work structures.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="sleep_hours" label="{{ __('Sleep Hours per Night') }}" min="2" max="12" step="0.5" suffix=" hrs" :tooltip="__('The average number of hours you sleep per night.')"/>
            </div>
            <div class="bs-field">
                <label class="bs-label" for="physical_activity_days">
                    {{ __('Exercise Days per Week') }}
                </label>
                <p class="text-[12px] text-slate-500 mb-1">{{ __('The number of days per week you engage in physical exercise (e.g. walking, gym, sports) for at least 20-30 minutes.') }}</p>
                <input type="number" id="physical_activity_days" name="physical_activity_days"
                    value="{{ old('physical_activity_days', 0) }}" min="0" max="7"
                    class="bs-input">
                <div class="flex justify-between text-[11px] text-slate-400 mt-1.5 leading-tight tabular-nums">
                    <span>0</span><span>7 {{ __('days') }}</span>
                </div>
            </div>
        </div>

        {{-- Boolean questions --}}
        <div class="mt-6 pt-5 border-t border-slate-100">
            <p class="bs-label mb-3 text-slate-500">{{ __('Additional Preferences') }}</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach([
                    ['uses_therapy', __('Uses Therapy'), __('Are you currently attending therapy or counseling sessions?')],
                    ['seeks_mental_health_support', __('Seeks Mental Health Support'), __('Have you actively sought any form of mental health support in the past few months?')],
                    ['job_change_intention', __('Job Change Intention'), __('Are you currently considering or planning to change jobs?')],
                    ['ai_tools_daily', __('Uses AI Tools Daily'), __('Do you use AI tools (e.g. Copilot, ChatGPT, Gemini) as part of your daily work?')],
                ] as [$field, $label, $tip])
                <div class="bs-bool-card">
                    <label class="bs-label">{{ $label }}</label>
                    <p class="text-[11px] text-slate-500 mb-2">{{ $tip }}</p>
                    <div class="bs-bool-options">
                        <label class="bs-bool-option">
                            <input type="radio" name="{{ $field }}" value="1" {{ old($field) == '1' ? 'checked' : '' }}>
                            <span>{{ __('Yes') }}</span>
                        </label>
                        <label class="bs-bool-option">
                            <input type="radio" name="{{ $field }}" value="0" {{ old($field, '0') == '0' ? 'checked' : '' }}>
                            <span>{{ __('No') }}</span>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="flex items-center justify-between mt-5">
        <button type="button" class="btn-back inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-white border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition-colors" data-prev="2">
            ← {{ __('Back') }}
        </button>
        <button type="button" class="btn-next inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg transition-colors" data-next="4">
            {{ __('Next') }} →
        </button>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     STEP 4: Psychological Indicators
     ══════════════════════════════════════════════════════════ --}}
<div class="step-card hidden" data-step="4">
    <div class="card p-5 sm:p-6">
        <div class="bs-section-header mb-4">
            <span class="bs-section-number">04</span>
            <span class="bs-section-icon">🧠</span>
            <div class="flex-1 min-w-0">
                <h3 class="bs-section-title">{{ __('Psychological Indicators') }}</h3>
                <p class="bs-section-subtitle">{{ __('Psychological indicators based on standardized questionnaires') }}</p>
            </div>
        </div>
        <div class="flex items-start gap-2 p-3 bg-blue-50 border border-blue-200 rounded-lg text-xs sm:text-sm text-blue-700 mb-5">
            <span class="text-base leading-none">⚠️</span>
            <span class="leading-snug"><strong>{{ __('Please answer honestly.') }}</strong> {{ __('Your data is private and only used for analysis.') }}</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-5">
            <div class="bs-field">
                <x-slider name="stress_score" label="{{ __('Stress Score') }}" min="1" max="10" step="0.5" suffix="/10" hint="1 ({{ __('Very Low') }}) → 10 ({{ __('Very High') }})" :tooltip="__('Your overall self-perceived stress level over the past few weeks. 1 = very low stress, 10 = very high stress.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="gad7_score" label="{{ __('GAD-7 Score') }}" min="0" max="21" hint="0 ({{ __('Minimal') }}) → 21 ({{ __('Severe') }}) · {{ __('standard GAD-7 questionnaire') }}" :tooltip="__('The GAD-7 (Generalized Anxiety Disorder 7-item) score measures the severity of anxiety symptoms. 0 = minimal anxiety, 21 = severe anxiety.')"/>
            </div>
            <div class="bs-field">
                <x-slider name="phq9_score" label="{{ __('PHQ-9 Score') }}" min="0" max="27" hint="0 ({{ __('None') }}) → 27 ({{ __('Severe') }}) · {{ __('standard PHQ-9 questionnaire') }}" :tooltip="__('The PHQ-9 (Patient Health Questionnaire-9) score measures the severity of depression symptoms. 0 = no symptoms, 27 = severe symptoms.')"/>
            </div>
        </div>
        <p class="text-xs text-slate-400 mt-4 leading-relaxed">
            {{ __('PHQ-9 & GAD-7 categories (e.g. "Mild", "Moderate", "Severe") are calculated automatically from the scores above — no need to select them manually.') }}
        </p>
    </div>

    {{-- Navigation --}}
    <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 mt-5">
        <button type="button" class="btn-back inline-flex items-center justify-center gap-2 px-6 py-2.5 w-full sm:w-auto bg-white border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition-colors" data-prev="3">
            ← {{ __('Back') }}
        </button>
        <button type="submit" id="submitBtn"
            class="inline-flex items-center justify-center gap-2 px-6 py-2.5 w-full sm:w-auto bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            {{ __('Analyze Burnout') }}
        </button>
    </div>
</div>

</form>

</div>{{-- /.bs-form-wrap --}}

@endsection

@push('scripts')
<script>
(function() {
    'use strict';

    // ── State ──────────────────────────────────────────────
    let currentStep = 1;
    const totalSteps = 4;

    const stepCards = document.querySelectorAll('.step-card');
    const progressBar = document.getElementById('progressBar');
    const stepDisplay = document.getElementById('stepDisplay');
    const percentDisplay = document.getElementById('percentDisplay');
    const validationError = document.getElementById('validationError');

    // ── Slider live update ────────────────────────────────
    document.querySelectorAll('.bs-slider').forEach(slider => {
        const input = slider.querySelector('input[type=range]');
        const display = slider.querySelector('.slider-val');
        if (input && display) {
            input.addEventListener('input', function() {
                display.textContent = this.value;
            });
        }
    });

    // ── Update Progress Bar ────────────────────────────────
    function updateProgress(step) {
        const percent = Math.round((step / totalSteps) * 100);
        progressBar.style.width = percent + '%';
        stepDisplay.textContent = step;
        percentDisplay.textContent = percent;

        // Update step dots & lines
        for (let i = 1; i <= totalSteps; i++) {
            const dot = document.getElementById('stepDot' + i);
            const line = document.getElementById('stepLine' + i);
            if (!dot) continue;

            if (i < step) {
                // Completed
                dot.className = 'w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-green-500 text-white';
                if (line) line.className = 'flex-1 h-0.5 mx-1 transition-all duration-300 bg-green-500';
            } else if (i === step) {
                // Active
                dot.className = 'w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-primary-600 text-white ring-2 ring-primary-300';
                if (line) line.className = 'flex-1 h-0.5 mx-1 transition-all duration-300 bg-slate-200';
            } else {
                // Inactive
                dot.className = 'w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300 bg-slate-200 text-slate-500';
                if (line) line.className = 'flex-1 h-0.5 mx-1 transition-all duration-300 bg-slate-200';
            }
        }
    }

    // ── Show / Hide Steps with slide animation ────────────
    function goToStep(targetStep) {
        if (targetStep < 1 || targetStep > totalSteps) return;
        if (targetStep === currentStep) return;

        const currentCard = document.querySelector('.step-card[data-step="' + currentStep + '"]');
        const targetCard = document.querySelector('.step-card[data-step="' + targetStep + '"]');
        if (!currentCard || !targetCard) return;

        const isForward = targetStep > currentStep;

        // Slide out current
        currentCard.style.transition = 'all 0.3s ease-in-out';
        currentCard.style.transform = isForward ? 'translateX(-30px)' : 'translateX(30px)';
        currentCard.style.opacity = '0';

        setTimeout(() => {
            currentCard.classList.add('hidden');
            currentCard.style.transform = '';
            currentCard.style.opacity = '';

            // Slide in target
            targetCard.classList.remove('hidden');
            targetCard.style.transform = isForward ? 'translateX(30px)' : 'translateX(-30px)';
            targetCard.style.opacity = '0';

            // Force reflow
            void targetCard.offsetWidth;

            targetCard.style.transition = 'all 0.35s ease-out';
            targetCard.style.transform = 'translateX(0)';
            targetCard.style.opacity = '1';

            setTimeout(() => {
                targetCard.style.transition = '';
                targetCard.style.transform = '';
                targetCard.style.opacity = '';
            }, 350);
        }, 250);

        currentStep = targetStep;
        updateProgress(currentStep);

        // Scroll to top of form
        document.querySelector('.bs-form-wrap').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // ── Validate Step ──────────────────────────────────────
    function validateStep(step) {
        const card = document.querySelector('.step-card[data-step="' + step + '"]');
        if (!card) return true;

        validationError.classList.add('hidden');
        validationError.innerHTML = '';
        const errors = [];

        if (step === 1) {
            // Step 1 is static profile data — always valid
            return true;
        }

        if (step === 2) {
            const workHours = card.querySelector('[name="work_hours_per_week"]');
            const meetings = card.querySelector('[name="meetings_per_day"]');
            const autonomy = card.querySelector('[name="autonomy_score"]');
            const deadline = card.querySelector('[name="deadline_pressure_score"]');
            const vacation = card.querySelector('[name="vacation_days_taken"]');

            if (workHours && (!workHours.value || parseFloat(workHours.value) < 1 || parseFloat(workHours.value) > 120)) {
                errors.push('Work Hours per Week harus antara 1–120.');
            }
            if (meetings && (!meetings.value || parseInt(meetings.value) < 0 || parseInt(meetings.value) > 20)) {
                errors.push('Meetings per Day harus antara 0–20.');
            }
            if (autonomy && (!autonomy.value || parseFloat(autonomy.value) < 1 || parseFloat(autonomy.value) > 10)) {
                errors.push('Autonomy Score harus antara 1–10.');
            }
            if (deadline && (!deadline.value || parseFloat(deadline.value) < 1 || parseFloat(deadline.value) > 10)) {
                errors.push('Deadline Pressure Score harus antara 1–10.');
            }
            if (vacation && (!vacation.value || parseInt(vacation.value) < 0 || parseInt(vacation.value) > 60)) {
                errors.push('Vacation Days Taken harus antara 0–60.');
            }
        }

        if (step === 3) {
            const jobSat = card.querySelector('[name="job_satisfaction"]');
            const mgr = card.querySelector('[name="manager_support"]');
            const wlb = card.querySelector('[name="work_life_balance"]');
            const social = card.querySelector('[name="social_support_score"]');
            const exercise = card.querySelector('[name="physical_activity_days"]');
            const sleep = card.querySelector('[name="sleep_hours"]');

            if (jobSat && (!jobSat.value || parseInt(jobSat.value) < 1 || parseInt(jobSat.value) > 10)) {
                errors.push('Job Satisfaction Score harus antara 1–10.');
            }
            if (mgr && (!mgr.value || parseInt(mgr.value) < 1 || parseInt(mgr.value) > 10)) {
                errors.push('Manager Support Score harus antara 1–10.');
            }
            if (wlb && (!wlb.value || parseInt(wlb.value) < 1 || parseInt(wlb.value) > 10)) {
                errors.push('Work-Life Balance Score harus antara 1–10.');
            }
            if (social && (!social.value || parseInt(social.value) < 1 || parseInt(social.value) > 10)) {
                errors.push('Social Support Score harus antara 1–10.');
            }
            if (exercise && (!exercise.value || parseInt(exercise.value) < 0 || parseInt(exercise.value) > 7)) {
                errors.push('Exercise Days per Week harus antara 0–7.');
            }
            if (sleep && (!sleep.value || parseFloat(sleep.value) < 1 || parseFloat(sleep.value) > 12)) {
                errors.push('Sleep Hours per Night harus antara 1–12.');
            }
        }

        if (step === 4) {
            const stress = card.querySelector('[name="stress_score"]');
            const gad7 = card.querySelector('[name="gad7_score"]');
            const phq9 = card.querySelector('[name="phq9_score"]');

            if (stress && (!stress.value || parseFloat(stress.value) < 1 || parseFloat(stress.value) > 10)) {
                errors.push('Stress Score harus antara 1–10.');
            }
            if (gad7 && (gad7.value === '' || parseInt(gad7.value) < 0 || parseInt(gad7.value) > 21)) {
                errors.push('GAD-7 Score harus antara 0–21.');
            }
            if (phq9 && (phq9.value === '' || parseInt(phq9.value) < 0 || parseInt(phq9.value) > 27)) {
                errors.push('PHQ-9 Score harus antara 0–27.');
            }
        }

        if (errors.length > 0) {
            validationError.classList.remove('hidden');
            validationError.innerHTML = '<ul class="space-y-1">' + errors.map(e => '<li>• ' + e + '</li>').join('') + '</ul>';
            return false;
        }

        return true;
    }

    // ── Event Listeners: Next buttons ─────────────────────
    document.querySelectorAll('.btn-next').forEach(btn => {
        btn.addEventListener('click', function() {
            const nextStep = parseInt(this.getAttribute('data-next'));
            if (validateStep(currentStep)) {
                goToStep(nextStep);
            }
        });
    });

    // ── Event Listeners: Back buttons ─────────────────────
    document.querySelectorAll('.btn-back').forEach(btn => {
        btn.addEventListener('click', function() {
            const prevStep = parseInt(this.getAttribute('data-prev'));
            validationError.classList.add('hidden');
            goToStep(prevStep);
        });
    });

    // ── Submit loading state ──────────────────────────────
    document.getElementById('assessmentForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Analyzing...';
    });

    // ── Initialize ─────────────────────────────────────────
    // Ensure step 1 is visible, others hidden
    stepCards.forEach(card => {
        const step = parseInt(card.getAttribute('data-step'));
        if (step === 1) {
            card.classList.remove('hidden');
            card.style.opacity = '1';
            card.style.transform = 'translateX(0)';
        } else {
            card.classList.add('hidden');
        }
    });

    // Initialize progress
    updateProgress(1);

    // Handle keyboard: Enter on Next/Back
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            const activeBtn = document.querySelector('.step-card:not(.hidden) .btn-next');
            if (activeBtn) {
                e.preventDefault();
                activeBtn.click();
            }
        }
    });

})();
</script>
@endpush

