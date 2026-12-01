{{-- @include('superadmin.partials.kpi', ['label' => '', 'value' => 0, 'hint' => null, 'suffix' => '', 'warn' => false]) --}}
@php
    $isNull = is_null($value);
    $warn   = $warn ?? false;
@endphp
<div class="rounded-xl border p-4 {{ $warn && !$isNull && $value > 0 ? 'border-brand-100 bg-brand-50/60' : 'border-slate-200 bg-white' }}">
    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
    <p class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">
        @if ($isNull)
            <span class="text-slate-300">–</span>
        @else
            {{ is_numeric($value) ? number_format($value, is_float($value + 0) && floor($value) != $value ? 1 : 0) : $value }}{{ $suffix ?? '' }}
        @endif
    </p>
    @if (!empty($hint))
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
</div>