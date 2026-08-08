@extends('layouts.auth')
@section('title', __('Register'))
@section('content')

<!-- Back to Login -->
<a href="{{ route('login') }}"
   class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-primary-600 transition-all group mb-4 sm:mb-5">
    <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    <span>{{ __('Back to Login') }}</span>
</a>

<div class="mb-5 sm:mb-6">
    <h2 class="text-lg sm:text-xl font-bold text-slate-800">{{ __('Create account') }}</h2>
    <p class="text-slate-500 text-sm mt-1">{{ __('Start monitoring your wellness today') }}</p>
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
<div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-600">
    <ul class="space-y-0.5">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
</div>
@endif

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Full Name') }}</label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="{{ __('John Doe') }}">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Email') }}</label>
        <input type="email" name="email" value="{{ old('email') }}" required
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="{{ __('you@example.com') }}">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Password') }}</label>
        <input type="password" name="password" required
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="{{ __('Min. 8 characters') }}">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ __('Confirm Password') }}</label>
        <input type="password" name="password_confirmation" required
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="{{ __('Repeat password') }}">
    </div>
    <button type="submit"
        class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg text-sm transition-colors">
        {{ __('Create Account') }}
    </button>
</form>

<p class="text-center text-sm text-slate-500 mt-5 sm:mt-6">
    {{ __('Already have an account?') }}
    <a href="{{ route('login') }}" class="text-primary-600 hover:underline font-medium">{{ __('Sign in') }}</a>
</p>
@endsection
