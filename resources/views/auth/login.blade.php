@extends('layouts.auth')
@section('title', __('Login'))
@section('content')
<!-- Back to Home -->
<a href="{{ url('/') }}"
   class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-primary-600 transition-all group mb-4 sm:mb-5">
    <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    <span>{{ __('Back to Home') }}</span>
</a>

<div class="mb-5 sm:mb-6">
    <h2 class="text-lg sm:text-xl font-bold text-slate-800">{{ __('Welcome back') }}</h2>
    <p class="text-slate-500 text-sm mt-1">{{ __('Sign in to your account') }}</p>
</div>

@if(session('success'))
<div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-700 flex items-start gap-2">
    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
    </svg>
    <span>{{ session('success') }}</span>
</div>
@endif

@if($errors->any())
<div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-600 flex items-start gap-2">
    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
    </svg>
    <span>{{ $errors->first() }}</span>
</div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Email') }}</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="you@example.com">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Password') }}</label>
        <input type="password" name="password" required
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="••••••••">
    </div>
    <div class="flex items-center justify-end">
        <a href="{{ route('password.request') }}"
           class="text-sm text-primary-600 hover:underline font-medium">
            {{ __('Forgot Password?') }}
        </a>
    </div>
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-slate-300 bg-white accent-primary-600">
            {{ __('Remember me') }}
        </label>
    </div>
    <button type="submit"
        class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg text-sm transition-colors">
        {{ __('Sign In') }}
    </button>
</form>

<p class="text-center text-sm text-slate-500 mt-5 sm:mt-6">
    {{ __("Don't have an account?") }}
    <a href="{{ route('register') }}" class="text-primary-600 hover:underline font-medium">{{ __('Create one') }}</a>
</p>

<!-- Back to Landing Page -->
<p class="text-center mt-4">
    <a href="{{ url('/') }}"
       class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-primary-600 transition-all group">
        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>{{ __('Back to Landing Page') }}</span>
    </a>
</p>
@endsection
