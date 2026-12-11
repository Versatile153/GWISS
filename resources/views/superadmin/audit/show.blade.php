@extends('superadmin.layouts.app')

@section('title', 'Audit entry #' . $log->id)

@section('content')
<div class="mb-4">
    <a href="{{ route('superadmin.audit') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">&larr; Back to audit trails</a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 bg-gray-50 px-6 py-5">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">{{ $log->description ?: ucfirst($log->event ?? 'Entry') }}</h2>
            <p class="mt-1 text-sm text-gray-500">{{ $log->created_at->format('M d, Y H:i:s') }} ({{ $log->created_at->diffForHumans() }})</p>
        </div>

        @if ($canRevert)
            <form method="POST" action="{{ route('superadmin.audit.revert', $log) }}"
                  onsubmit="return confirm('Revert this record to its previous values?')">
                @csrf
                <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                    Revert this change
                </button>
            </form>
        @endif
    </div>

    <dl class="grid gap-4 px-6 py-5 text-sm sm:grid-cols-3">
        <div>
            <dt class="text-xs font-semibold uppercase text-gray-500">Actor</dt>
            <dd class="mt-1 text-gray-900">{{ $log->causer->name ?? 'System/Guest' }}</dd>
            @if ($log->causer?->email)<dd class="text-xs text-gray-500">{{ $log->causer->email }}</dd>@endif
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase text-gray-500">Event</dt>
            <dd class="mt-1 text-gray-900">{{ ucfirst($log->event ?? 'logged') }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold uppercase text-gray-500">Target</dt>
            <dd class="mt-1 text-gray-900">
                {{ $log->subject_type ? class_basename($log->subject_type) . ' #' . $log->subject_id : '—' }}
                @if ($log->subject_type && ! $log->subject)
                    <span class="text-xs text-gray-400">(record no longer exists)</span>
                @endif
            </dd>
        </div>
    </dl>

    <div class="overflow-x-auto border-t border-gray-100">
        @if ($keys->isNotEmpty())
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                        <th class="px-6 py-3 font-medium">Field</th>
                        <th class="px-6 py-3 font-medium">Before</th>
                        <th class="px-6 py-3 font-medium">After</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-mono text-xs">
                    @foreach ($keys as $k)
                        @php
                            $before = $old->get($k);
                            $after  = $new->get($k);
                            $fmt = fn ($v) => is_array($v) ? json_encode($v) : (is_null($v) ? '—' : (string) $v);
                            $hidden = in_array($k, ['password', 'remember_token'], true);
                        @endphp
                        <tr>
                            <td class="px-6 py-3 font-semibold text-gray-800">{{ $k }}</td>
                            <td class="px-6 py-3 text-red-700">{{ $hidden ? '••••••' : $fmt($before) }}</td>
                            <td class="px-6 py-3 text-green-700">{{ $hidden ? '••••••' : $fmt($after) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <pre class="whitespace-pre-wrap px-6 py-5 font-mono text-xs text-gray-700">{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</pre>
        @endif
    </div>
</div>
@endsection