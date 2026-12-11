@extends('superadmin.layouts.app')

@section('title', 'Global Audit Trails')

@php
    $badge = [
        'created'  => 'bg-green-100 text-green-700',
        'updated'  => 'bg-blue-100 text-blue-700',
        'deleted'  => 'bg-red-100 text-red-700',
        'restored' => 'bg-emerald-100 text-emerald-700',
        'reverted' => 'bg-amber-100 text-amber-800',
        'exported' => 'bg-slate-100 text-slate-700',
        'pruned'   => 'bg-rose-100 text-rose-700',
    ];
@endphp

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">System Activity Log</h2>
            <p class="text-sm text-gray-500 mt-1">A complete record of all changes across the application.</p>
        </div>
        @if ($can['export'])
            <a href="{{ route('superadmin.audit.export', $filters) }}"
               class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Export CSV
            </a>
        @endif
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('superadmin.audit') }}" class="grid gap-3 border-b border-gray-100 px-6 py-4 sm:grid-cols-2 lg:grid-cols-6">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search description, ID or payload"
               class="rounded-lg border border-gray-300 px-3 py-2 text-sm lg:col-span-2">
        <select name="event" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">All events</option>
            @foreach ($events as $e)
                <option value="{{ $e }}" @selected(($filters['event'] ?? '') === $e)>{{ ucfirst($e) }}</option>
            @endforeach
        </select>
        <select name="subject" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">All models</option>
            @foreach ($subjects as $s)
                <option value="{{ $s }}" @selected(($filters['subject'] ?? '') === $s)>{{ class_basename($s) }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" aria-label="From date">
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm" aria-label="To date">
        <div class="flex gap-2 sm:col-span-2 lg:col-span-6">
            <button type="submit" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Apply filters</button>
            @if (array_filter($filters))
                <a href="{{ route('superadmin.audit') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Clear</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100 bg-gray-50">
                    <th class="px-6 py-4 font-medium w-48">Timestamp</th>
                    <th class="px-6 py-4 font-medium">Actor</th>
                    <th class="px-6 py-4 font-medium">Event</th>
                    <th class="px-6 py-4 font-medium">Target Model</th>
                    <th class="px-6 py-4 font-medium w-1/4">Details</th>
                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse($logs as $log)
                    @php
                        $revertable = $can['revert'] && $log->event === 'updated' && $log->subject && collect($log->properties->get('old', []))->isNotEmpty();
                        $restorable = $can['revert'] && $log->event === 'deleted';
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                            {{ $log->created_at->format('M d, Y') }}<br>
                            <span class="text-xs">{{ $log->created_at->format('H:i:s') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $log->causer ? $log->causer->name : 'System/Guest' }}</div>
                            @if($log->causer)
                                <div class="text-xs text-gray-500">{{ $log->causer->email }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $badge[$log->event] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ strtoupper($log->event ?? 'logged') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if ($log->subject_type)
                                <span class="font-medium text-gray-800">{{ class_basename($log->subject_type) }}</span>
                                <span class="text-xs text-gray-400 ml-1">#{{ $log->subject_id }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ \Illuminate\Support\Str::limit($log->description, 60) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                <a href="{{ route('superadmin.audit.show', $log) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View</a>

                                @if ($revertable || $restorable)
                                    <form method="POST" action="{{ route('superadmin.audit.revert', $log) }}"
                                          onsubmit="return confirm('{{ $restorable ? 'Restore this deleted record?' : 'Revert this record to its previous values?' }}')">
                                        @csrf
                                        <button type="submit" class="text-sm font-medium text-amber-700 hover:text-amber-900">
                                            {{ $restorable ? 'Restore' : 'Revert' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            No activity matches your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $logs->links() }}
        </div>
    @endif

    {{-- Retention --}}
    @if ($can['prune'])
        <details class="border-t border-gray-100 bg-red-50/40 px-6 py-4">
            <summary class="cursor-pointer text-sm font-semibold text-red-700">Retention: delete old entries</summary>
            <form method="POST" action="{{ route('superadmin.audit.prune') }}" class="mt-3 flex flex-wrap items-end gap-3"
                  onsubmit="return confirm('This permanently deletes audit entries. Continue?')">
                @csrf
                <label class="text-sm text-gray-700">Older than (days, min 30)
                    <input type="number" name="days" min="30" max="3650" value="365" required
                           class="mt-1 block w-32 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </label>
                <label class="text-sm text-gray-700">Type PRUNE to confirm
                    <input type="text" name="confirm" required autocomplete="off"
                           class="mt-1 block w-40 rounded-lg border border-gray-300 px-3 py-2 text-sm">
                </label>
                <button type="submit" class="rounded-lg bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Delete entries</button>
            </form>
        </details>
    @endif
</div>
@endsection