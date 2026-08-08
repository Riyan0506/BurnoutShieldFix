@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')

<!-- Back to Login -->
<a href="{{ route('login') }}"
   class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-primary-600 transition-all group mb-4 sm:mb-5">
    <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    <span>Kembali ke Login</span>
</a>

<!-- Icon -->
<div class="flex items-center justify-center w-14 h-14 mx-auto mb-4 bg-primary-100 rounded-full">
    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
    </svg>
</div>

<div class="mb-5 sm:mb-6 text-center">
    <h2 class="text-lg sm:text-xl font-bold text-slate-800">Reset Password</h2>
    <p class="text-slate-500 text-sm mt-1">
        Buat password baru untuk akun Anda.
    </p>
</div>

@if($errors->any())
<div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-600">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('password.update') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ $email ?? old('email') }}" required readonly
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-200 bg-slate-50 text-slate-500 rounded-lg text-sm cursor-not-allowed">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Password Baru</label>
        <input type="password" name="password" required autofocus
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="Min. 8 characters">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required
            class="w-full px-3 py-2.5 sm:px-3.5 border border-slate-300 bg-white text-slate-800 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
            placeholder="Ulangi password">
    </div>

    <button type="submit"
        class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg text-sm transition-colors">
        Perbarui Password
    </button>
</form>

<p class="text-center text-sm text-slate-500 mt-5 sm:mt-6">
    Kembali ke
    <a href="{{ route('login') }}" class="text-primary-600 hover:underline font-medium">Login</a>
</p>
@endsection
