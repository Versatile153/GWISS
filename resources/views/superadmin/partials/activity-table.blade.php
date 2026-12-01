{{--
    @include('superadmin.partials.activity-table', ['logs' => $logs, 'showActor' => true])

    Add 'selectable' => true to show row checkboxes + a Delete button per row
    (used by the account activity page together with superadmin.activity._log-tools).
--}}
@php
    $showActor  = $showActor ?? true;
    $selectable = $selectable ?? false;
    $colCount   = 4 + ($showActor ? 1 : 0) + ($selectable ? 2 : 0);
    $styles = [
        'created' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'updated' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'deleted' => 'bg-red-50 text-red-700 ring-red-600/20',
        'login'   => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'logout'  => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        'request' => 'bg-brand-50 text-brand-700 ring-brand-600/20',
    ];
@endphp

<div class="overflow-x-auto">
    <table class="w-full min-w-[680px] text-left text-sm">
        <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
            <tr>
                @if ($selectable)
                    <th scope="col" class="w-10 px-6 py-3">
                        <input type="checkbox" id="log-check-all" class="rounded border-slate-300" aria-label="Select all entries on this page">
                    </th>
                @endif
                @if ($showActor)<th scope="col" class="px-6 py-3">Actor</th>@endif
                <th scope="col" class="px-6 py-3">Action</th>
                <th scope="col" class="px-6 py-3">Record</th>
                <th scope="col" class="px-6 py-3">Details</th>
                <th scope="col" class="px-6 py-3 text-right">When</th>
                @if ($selectable)<th scope="col" class="px-6 py-3"><span class="sr-only">Delete</span></th>@endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                @php
                    $event = $log->event ?: 'event';
                    $props = $log->properties;
                    $attrs = $props->get('attributes');
                    $detail = null;
                    if (is_array($attrs) && $attrs) {
                        $detail = 'Changed ' . collect(array_keys($attrs))->take(4)->implode(', ') . (count($attrs) > 4 ? ' and more' : '');
                    } elseif ($props->has('path')) {
                        $detail = trim($props->get('method', '') . ' ' . $props->get('path') . ', IP ' . $props->get('ip', 'unknown'));
                    } elseif ($props->has('ip')) {
                        $detail = 'IP ' . $props->get('ip') . ($props->get('guard') ? ' (' . $props->get('guard') . ' guard)' : '');
                    }
                @endphp
                <tr class="transition-colors hover:bg-slate-50">
                    @if ($selectable)
                        <td class="px-6 py-3.5">
                            <input type="checkbox" class="js-log-check rounded border-slate-300" value="{{ $log->id }}" aria-label="Select log entry {{ $log->id }}">
                        </td>
                    @endif
                    @if ($showActor)
                        <td class="px-6 py-3.5">
                            <p class="font-semibold text-slate-900">{{ $log->causer?->name ?? 'System' }}</p>
                            @if ($log->causer_type)<p class="text-xs text-slate-500">{{ class_basename($log->causer_type) }}</p>@endif
                        </td>
                    @endif
                    <td class="px-6 py-3.5">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $styles[$event] ?? 'bg-slate-100 text-slate-600 ring-slate-500/20' }}">{{ ucfirst($event) }}</span>
                        @if ($log->description && strtolower($log->description) !== $event)
                            <p class="mt-1 max-w-[220px] truncate text-xs text-slate-500" title="{{ $log->description }}">{{ $log->description }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-3.5 text-slate-700">
                        @if ($log->subject_type)
                            {{ class_basename($log->subject_type) }}
                            <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-slate-500">#{{ $log->subject_id }}</span>
                        @else
                            <span class="text-slate-400">–</span>
                        @endif
                    </td>
                    <td class="max-w-[280px] px-6 py-3.5 text-slate-600">
                        <span class="block truncate" title="{{ $detail }}">{{ $detail ?? '–' }}</span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-3.5 text-right text-slate-500">
                        <time datetime="{{ $log->created_at->toIso8601String() }}" title="{{ $log->created_at->format('d M Y, H:i:s') }}">{{ $log->created_at->diffForHumans() }}</time>
                    </td>
                    @if ($selectable)
                        <td class="px-6 py-3.5 text-right">
                            <button type="button"
                                    class="js-log-delete text-xs font-semibold text-red-600 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500"
                                    data-action="{{ route('superadmin.activity.logs.destroy', $log->id) }}">Delete</button>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $colCount }}" class="px-6 py-14 text-center">
                        <p class="font-semibold text-slate-700">No activity recorded</p>
                        <p class="mt-1 text-slate-500">Sign-ins, changes and actions will appear here as they happen.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>