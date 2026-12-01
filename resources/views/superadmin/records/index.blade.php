@extends('superadmin.layouts.app')

@section('title', $entry['label'])

@section('content')
@php
    $fmt = function ($v) {
        if (is_null($v) || $v === '') return '–';
        if ($v instanceof \Carbon\CarbonInterface) return $v->format('d M Y, H:i');
        if (is_bool($v)) return $v ? 'Yes' : 'No';
        if (is_array($v)) return \Illuminate\Support\Str::limit(json_encode($v), 80);
        return \Illuminate\Support\Str::limit((string) $v, 60);
    };
@endphp

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">{{ $entry['label'] }}</h2>
            <p class="text-sm text-slate-500">{{ number_format($rows->total()) }} {{ \Illuminate\Support\Str::plural('record', $rows->total()) }}, newest first</p>
        </div>

        @if (!empty($entry['search']))
            <form method="GET" class="flex gap-2" role="search">
                <label for="q" class="sr-only">Search {{ $entry['label'] }}</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Search {{ strtolower($entry['label']) }}"
                       class="w-64 max-w-full rounded-lg border border-slate-200 px-3 py-2 text-sm placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">Search</button>
            </form>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                <tr>
                    @foreach ($columns as $col)
                        <th scope="col" class="whitespace-nowrap px-6 py-3">{{ \Illuminate\Support\Str::headline($col) }}</th>
                    @endforeach
                    <th scope="col" class="px-6 py-3"><span class="sr-only">Open</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rows as $row)
                    <tr class="transition-colors hover:bg-slate-50">
                        @foreach ($columns as $col)
                            <td class="max-w-[260px] truncate px-6 py-3 {{ $loop->first ? 'font-semibold text-slate-900' : 'text-slate-600' }}">{{ $fmt($row->getAttribute($col)) }}</td>
                        @endforeach
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('superadmin.records.show', [$model, $row->getKey()]) }}" class="rounded text-sm font-semibold text-brand-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">Open</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}" class="px-6 py-14 text-center">
                            <p class="font-semibold text-slate-700">No records found</p>
                            <p class="mt-1 text-slate-500">{{ $q !== '' ? 'Try a different search term.' : 'Records will appear here once they are created.' }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($rows->hasPages())
        <div class="border-t border-slate-200 px-6 py-4">{{ $rows->links() }}</div>
    @endif
</section>
@endsection