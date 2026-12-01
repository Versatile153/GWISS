{{-- @include('superadmin.partials.bars', ['title' => '', 'data' => ['label' => 12], 'color' => 'bg-sky-500', 'suffix' => '', 'empty' => '']) --}}
@php
    $data   = collect($data ?? []);
    $max    = max(1, (float) $data->max());
    $color  = $color ?? 'bg-brand-500';
    $suffix = $suffix ?? '';
@endphp
<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <h3 class="text-sm font-bold text-slate-900">{{ $title }}</h3>

    @if ($data->isEmpty())
        <p class="mt-4 text-sm text-slate-500">{{ $empty ?? 'No data recorded yet.' }}</p>
    @else
        <ul class="mt-4 space-y-3">
            @foreach ($data as $label => $value)
                <li>
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="truncate text-slate-700">{{ $label === '' || is_null($label) ? 'Not set' : ucfirst(str_replace('_', ' ', (string) $label)) }}</span>
                        <span class="shrink-0 font-semibold tabular-nums text-slate-900">{{ number_format($value, floor($value) != $value ? 1 : 0) }}{{ $suffix }}</span>
                    </div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full {{ $color }}" style="width: {{ round(($value / $max) * 100) }}%"></div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>