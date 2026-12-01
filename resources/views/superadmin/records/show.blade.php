@extends('superadmin.layouts.app')

@section('title', $entry['label'] . ' #' . $record->getKey())

@section('actions')
    <a href="{{ route('superadmin.records.index', $model) }}"
       class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
        Back to {{ strtolower($entry['label']) }}
    </a>
@endsection

@section('content')
@php
    $fmt = function ($v) {
        if (is_null($v) || $v === '') return '–';
        if (is_bool($v)) return $v ? 'Yes' : 'No';
        if (is_array($v)) return json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return (string) $v;
    };
@endphp

<div class="space-y-6">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <h2 class="border-b border-slate-200 px-6 py-4 text-base font-bold text-slate-900">Record details</h2>
        <dl class="divide-y divide-slate-100 text-sm">
            @foreach ($attributes as $key => $value)
                <div class="grid gap-1 px-6 py-3 sm:grid-cols-4 sm:gap-4">
                    <dt class="font-medium text-slate-500">{{ \Illuminate\Support\Str::headline($key) }}</dt>
                    <dd class="whitespace-pre-wrap break-words text-slate-900 sm:col-span-3">{{ $fmt($value) }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <h2 class="border-b border-slate-200 px-6 py-4 text-base font-bold text-slate-900">Change history</h2>
        @include('superadmin.partials.activity-table', ['logs' => $history, 'showActor' => true])
    </section>
</div>
@endsection