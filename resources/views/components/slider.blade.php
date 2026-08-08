@props(['name', 'label', 'min' => 0, 'max' => 10, 'value' => null, 'step' => 1, 'suffix' => '', 'unit' => '', 'hint' => '', 'tooltip' => null])

@php
    $defaultValue = $value ?? $min;
@endphp

<div class="bs-slider w-full min-w-0 mb-4 flex flex-col justify-between">
    {{-- Header: label (left) + value (right) --}}
    <div class="flex items-start justify-between gap-2 mb-1">
        <label class="text-sm font-medium text-slate-700 flex-1 min-w-0 leading-5 line-clamp-2 pr-1">
            {{ $label }}
        </label>
        <span class="text-sm font-semibold text-primary-600 flex-shrink-0 leading-5 whitespace-nowrap tabular-nums mt-px">
            <span class="slider-val">{{ old($name, $defaultValue) }}</span><span class="text-slate-400 font-medium">{{ $suffix }}{{ $unit }}</span>
        </span>
    </div>

    {{-- Inline help text - always visible --}}
    @if($tooltip)
    <p class="text-xs text-slate-500 mb-2 leading-relaxed">
        {{ $tooltip }}
    </p>
    @endif

    {{-- Slider track --}}
    <div class="mt-auto">
        <input type="range"
               name="{{ $name }}"
               min="{{ $min }}" max="{{ $max }}" step="{{ $step }}"
               value="{{ old($name, $defaultValue) }}"
               class="bs-range w-full h-1.5 bg-slate-200 rounded-full appearance-none cursor-pointer accent-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-200">
    </div>

    {{-- Footer: hint (split by →) | single hint | min..max bounds --}}
    @if($hint && str_contains($hint, '→'))
    <div class="flex justify-between text-[11px] text-slate-400 mt-1.5 leading-tight gap-2">
        <span class="truncate min-w-0 flex-1">{{ explode('→', $hint)[0] ?? '' }}</span>
        <span class="truncate text-right min-w-0 flex-1">{{ explode('→', $hint)[1] ?? '' }}</span>
    </div>
    @elseif($hint)
    <div class="text-[11px] text-slate-400 mt-1.5 leading-tight">{{ $hint }}</div>
    @else
    <div class="flex justify-between text-[11px] text-slate-400 mt-1.5 leading-tight tabular-nums">
        <span>{{ $min }}</span><span>{{ $max }}</span>
    </div>
    @endif
</div>
