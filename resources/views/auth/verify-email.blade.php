@extends('layouts.auth')
@section('title', 'Verify Your Email')
@section('content')

<!-- Back to Login → logs out first, then redirects to login (breaks redirect loop) -->
<form method="POST" action="{{ route('logout') }}" class="mb-4 sm:mb-5">
    @csrf
    <button type="submit"
       class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-primary-600 transition-all group">
        <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>{{ __('Back to Login') }}</span>
    </button>
</form>

<!-- Icon -->
<div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-amber-100 rounded-full">
    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
    </svg>
</div>

<div class="mb-5 sm:mb-6 text-center">
    <h2 class="text-lg sm:text-xl font-bold text-slate-800">{{ __('Verify Your Email') }}</h2>
    <p class="text-slate-500 text-sm mt-2 leading-relaxed">
        {{ __('Before proceeding, please verify your email by clicking the link we have sent.') }}
    </p>
    @if(auth()->user())
        <p class="text-sm font-semibold text-primary-600 mt-2 break-all">
            {{ auth()->user()->email }}
        </p>
    @endif
</div>

@if(session('success'))
<div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-700 flex items-start gap-2">
    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
    </svg>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('warning') || $errors->any())
<div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-700 flex items-start gap-2">
    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
    </svg>
    <span>{{ session('warning') ?: $errors->first() }}</span>
</div>
@endif

<div class="bg-slate-50 rounded-lg border border-slate-200 p-4 mb-5">
    <p class="text-xs text-slate-600 leading-relaxed">
        <strong>{{ __('Did not receive the email?') }}</strong> {{ __('Check your Spam or Promotions folder. If the link has expired, you can resend the verification link below.') }}
    </p>
</div>

<form method="POST" action="{{ route('verification.resend') }}" class="mb-3">
    @csrf
    <button type="submit"
        class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg text-sm transition-colors flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        {{ __('Resend Verification Email') }}
    </button>
</form>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit"
        class="w-full py-2.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium rounded-lg text-sm transition-colors">
        {{ __('Logout') }}
    </button>
</form>
@endsection
