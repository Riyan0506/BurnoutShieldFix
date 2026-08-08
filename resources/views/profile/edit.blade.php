@extends('layouts.app')
@section('title', __('Edit Profile'))
@section('page-title', __('Edit Profile'))
@section('page-subtitle', __('Update your personal and demographic information'))

@section('content')
@if($errors->any())
<div class="mb-4 sm:mb-5 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600">
    <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('profile.update') }}">
@csrf @method('PUT')

<div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-5">

{{-- Account Info --}}
<div class="card p-4 sm:p-5 lg:p-6">
    <h3 class="font-semibold text-slate-800 mb-4 text-sm sm:text-base">{{ __('Account Information') }}</h3>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Full Name') }} *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Email Address') }} *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
    </div>

    <div class="border-t border-slate-200 my-4 sm:my-5"></div>
    <h3 class="font-semibold text-slate-800 mb-4 text-sm sm:text-base">{{ __('Change Password') }} <span class="text-xs text-slate-400 font-normal">({{ __('leave blank to keep current') }})</span></h3>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Current Password') }}</label>
            <input type="password" name="current_password" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('New Password') }}</label>
            <input type="password" name="password" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Confirm New Password') }}</label>
            <input type="password" name="password_confirmation" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
    </div>
</div>

{{-- Demographic Data --}}
<div class="card p-4 sm:p-5 lg:p-6">
    <h3 class="font-semibold text-slate-800 mb-4 text-sm sm:text-base">{{ __('Demographic & Career Data') }}</h3>
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Age') }}</label>
                <input type="number" name="age" value="{{ old('age', $user->demographic?->age) }}" min="16" max="80"
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Gender') }}</label>
                <select name="gender" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::getLocalizedGenderOptions() as $value => $label)
                    <option value="{{ $value }}" {{ old('gender', $user->demographic?->gender) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Country') }}</label>
                <select name="country" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::COUNTRY_OPTIONS as $c)
                    <option value="{{ $c }}" {{ old('country', $user->demographic?->country) == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Job Role') }}</label>
                <select name="job_role" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::JOB_ROLE_OPTIONS as $role)
                    <option value="{{ $role }}" {{ old('job_role', $user->demographic?->job_role) == $role ? 'selected' : '' }}>{{ $role }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Seniority Level') }}</label>
                <select name="seniority_level" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::getLocalizedSeniorityOptions() as $value => $label)
                    <option value="{{ $value }}" {{ old('seniority_level', $user->demographic?->seniority_level) == $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Years of Experience') }}</label>
                <input type="number" name="experience_years" step="0.5" value="{{ old('experience_years', $user->demographic?->experience_years) }}" min="0" max="50"
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Years at Company') }}</label>
                <input type="number" name="years_at_company" step="0.5" value="{{ old('years_at_company', $user->demographic?->years_at_company) }}" min="0" max="50"
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Company Size') }}</label>
                <select name="company_size" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::COMPANY_SIZE_OPTIONS as $s)
                    <option value="{{ $s }}" {{ old('company_size', $user->demographic?->company_size) == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Industry') }}</label>
                <select name="industry" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::INDUSTRY_OPTIONS as $i)
                    <option value="{{ $i }}" {{ old('industry', $user->demographic?->industry) == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Work Mode') }}</label>
                <select name="work_mode" class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">{{ __('Select...') }}</option>
                    @foreach(\App\Support\BurnoutFeatures::WORK_MODE_OPTIONS as $m)
                    <option value="{{ $m }}" {{ old('work_mode', $user->demographic?->work_mode) == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Salary (USD)') }}</label>
                <input type="number" id="salary_usd" name="salary_usd" value="{{ old('salary_usd', $user->demographic?->salary_usd) }}" min="0" max="2000000" step="0.01"
                    placeholder="{{ __('e.g. 5000') }}"
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">

                {{-- Currency converter helper --}}
                <div class="mt-2 p-2.5 bg-slate-50 border border-slate-200 rounded-lg">
                    <p class="text-[11px] font-medium text-slate-500 mb-1.5">
                        {{ __('Not paid in USD? Convert your salary here:') }}
                    </p>
                    <div class="flex items-center gap-1.5">
                        <select id="currency_select" class="px-2 py-1.5 border border-slate-300 rounded-md text-xs bg-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="IDR" data-rate="18029.00">🇮🇩 IDR</option>
                            <option value="USD" data-rate="1">🇺🇸 USD</option>
                            <option value="EUR" data-rate="0.92">🇪🇺 EUR</option>
                            <option value="GBP" data-rate="0.79">🇬🇧 GBP</option>
                            <option value="SGD" data-rate="1.34">🇸🇬 SGD</option>
                            <option value="MYR" data-rate="4.47">🇲🇾 MYR</option>
                            <option value="JPY" data-rate="151.50">🇯🇵 JPY</option>
                            <option value="AUD" data-rate="1.53">🇦🇺 AUD</option>
                            <option value="INR" data-rate="83.40">🇮🇳 INR</option>
                            <option value="PHP" data-rate="58.60">🇵🇭 PHP</option>
                        </select>
                        <input type="number" id="currency_amount" min="0" step="any"
                            placeholder="{{ __('Amount') }}"
                            class="flex-1 min-w-0 px-2 py-1.5 border border-slate-300 rounded-md text-xs focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5" id="currency_hint">
                        {{ __('Enter an amount above — the Salary (USD) field will update automatically.') }}
                    </p>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Team Size') }}</label>
                <input type="number" name="team_size" value="{{ old('team_size', $user->demographic?->team_size) }}" min="1" max="500"
                    class="w-full px-3 py-2 sm:px-3.5 sm:py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-3">{{ __('Therapy Access') }}?</label>
            <div class="flex gap-4 sm:gap-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="therapy_access" value="1" {{ old('therapy_access', $user->demographic?->therapy_access) == '1' ? 'checked' : '' }} class="text-primary-600">
                    <span class="text-sm text-slate-700">{{ __('Yes') }}</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="therapy_access" value="0" {{ !old('therapy_access', $user->demographic?->therapy_access) ? 'checked' : '' }} class="text-primary-600">
                    <span class="text-sm text-slate-700">{{ __('No') }}</span>
                </label>
            </div>
        </div>
    </div>
</div>
</div>

<div class="flex flex-col sm:flex-row gap-3 mt-4 sm:mt-5">
    <button type="submit" class="btn-primary justify-center sm:justify-start">💾 {{ __('Save Changes') }}</button>
    <a href="{{ route('profile.show') }}" class="btn-secondary justify-center sm:justify-start">{{ __('Cancel') }}</a>
</div>
</form>

@push('scripts')
<script>
(function() {
    'use strict';
    const currencySelect = document.getElementById('currency_select');
    const currencyAmount = document.getElementById('currency_amount');
    const salaryInput = document.getElementById('salary_usd');
    const hint = document.getElementById('currency_hint');
    if (!currencySelect || !currencyAmount || !salaryInput) return;

    function convert() {
        const rate = parseFloat(currencySelect.selectedOptions[0].dataset.rate || '1');
        const amount = parseFloat(currencyAmount.value);
        const code = currencySelect.value;

        if (isNaN(amount) || amount <= 0) {
            hint.textContent = @json(__('Enter an amount above — the Salary (USD) field will update automatically.'));
            return;
        }

        // rate is "units of this currency per 1 USD", so USD = amount / rate
        const usd = amount / rate;
        salaryInput.value = usd.toFixed(2);

        const formattedAmount = amount.toLocaleString('en-US', { maximumFractionDigits: 2 });
        const formattedUsd = usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        hint.textContent = `${formattedAmount} ${code} ≈ $${formattedUsd} USD (1 USD = ${rate} ${code})`;
    }

    currencyAmount.addEventListener('input', convert);
    currencySelect.addEventListener('change', convert);
})();
</script>
@endpush
@endsection
