@props(['variant' => 'light'])
@php
    $current = app()->getLocale();
    $base = 'px-2.5 py-1 text-xs font-bold rounded-md transition-colors';
    $activeClass = $variant === 'dark'
        ? 'bg-white text-slate-800'
        : 'bg-primary-500 text-white';
    $inactiveClass = $variant === 'dark'
        ? 'text-slate-300 hover:text-white'
        : 'text-slate-500 hover:text-primary-600 hover:bg-slate-100';
@endphp
<div class="inline-flex items-center gap-0.5 p-0.5 rounded-lg {{ $variant === 'dark' ? 'bg-slate-700/60' : 'bg-slate-100' }}" title="{{ __('Language') }}">
    <a 
        href="/language/en"
        class="{{ $base }} {{ $current === 'en' ? $activeClass : $inactiveClass }}"
    >
        EN
    </a>
    <a 
        href="/language/id"
        class="{{ $base }} {{ $current === 'id' ? $activeClass : $inactiveClass }}"
    >
        IDN
    </a>
</div>
