@extends('layouts.app')
@section('title', __('My Profile'))
@section('page-title', __('My Profile'))
@section('page-subtitle', __('Account information'))

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
    {{-- Avatar Card --}}
    <div class="card p-5 sm:p-6 lg:p-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-primary-600 flex items-center justify-center text-white text-2xl sm:text-3xl font-bold mb-3">
            {{ strtoupper(substr($user->name,0,1)) }}
        </div>
        <h2 class="font-semibold text-slate-800 text-base sm:text-lg">{{ $user->name }}</h2>
        <p class="text-slate-500 text-sm break-all">{{ $user->email }}</p>
        <p class="mt-2 text-xs font-medium text-primary-600 bg-primary-50 px-3 py-1 rounded-full">
            {{ $user->demographic?->job_role ?? __('No Role Set') }}
        </p>
        <div class="mt-4 text-xs text-slate-400">{{ __('Member since') }} {{ $user->created_at->format('M Y') }}</div>
    </div>

    {{-- Demographic & Career Data --}}
    <div class="card p-4 sm:p-5 lg:p-6 xl:col-span-2">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 sm:mb-5 gap-3">
            <h3 class="font-semibold text-slate-800 text-sm sm:text-base">{{ __('Demographic & Career Data') }}</h3>
            <a href="{{ route('profile.edit') }}" class="btn-primary text-xs py-1.5 px-3 w-full sm:w-auto text-center justify-center">✏️ {{ __('Edit Profile') }}</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 sm:gap-y-5 gap-x-4 sm:gap-x-6">
            {{-- Age --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Age') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->age ?? '—' }}</div>
            </div>
            {{-- Gender --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Gender') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->gender ?? '—' }}</div>
            </div>
            {{-- Country --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Country') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->country ?? '—' }}</div>
            </div>
            {{-- Job Role --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Job Role') }}</div>
                <div class="text-sm font-medium">
                    @if($user->demographic?->job_role)
                        <span class="inline-block text-xs font-medium text-primary-600 bg-primary-50 px-3 py-1 rounded-full">{{ $user->demographic->job_role }}</span>
                    @else
                        <span class="text-slate-800">—</span>
                    @endif
                </div>
            </div>
            {{-- Seniority Level --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Seniority Level') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->seniority_level ?? '—' }}</div>
            </div>
            {{-- Years of Experience --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Years of Experience') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->experience_years ? $user->demographic->experience_years.' '.__('yrs') : '—' }}</div>
            </div>
            {{-- Years at Company --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Years at Company') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->years_at_company ? $user->demographic->years_at_company.' '.__('yrs') : '—' }}</div>
            </div>
            {{-- Company Size --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Company Size') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->company_size ?? '—' }}</div>
            </div>
            {{-- Industry --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Industry') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->industry ?? '—' }}</div>
            </div>
            {{-- Work Mode --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Work Mode') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->work_mode ?? '—' }}</div>
            </div>
            {{-- Salary (USD) --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Salary (USD)') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->salary_usd ? '$'.number_format($user->demographic->salary_usd, 0, ',', '.') : '—' }}</div>
            </div>
            {{-- Team Size --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Team Size') }}</div>
                <div class="text-sm font-medium text-slate-800">{{ $user->demographic?->team_size ?? '—' }}</div>
            </div>
            {{-- Therapy Access --}}
            <div>
                <div class="text-xs text-slate-500 mb-1">{{ __('Therapy Access') }}</div>
                <div class="text-sm font-medium">
                    @if($user->demographic?->therapy_access === null)
                        <span class="text-slate-800">—</span>
                    @elseif($user->demographic->therapy_access)
                        <span class="inline-block text-xs font-medium text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">{{ __('Yes') }}</span>
                    @else
                        <span class="inline-block text-xs font-medium text-slate-500 bg-slate-100 px-3 py-1 rounded-full">{{ __('No') }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
