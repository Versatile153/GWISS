@extends('superadmin.layouts.app')

@section('title', $person->name)

@section('actions')
    <a href="{{ route('superadmin.activity.index', ['type' => $backType]) }}"
       class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
        All {{ strtolower(\App\Http\Controllers\SuperAdmin\ActivityController::TYPES[$backType]) }}
    </a>
@endsection

@section('content')
@php
    $isSuper  = $kind === 'super-admin';
    $roleName = $isSuper ? 'Super admin' : ($person->role?->label ?? ucfirst($person->role?->name ?? 'No role'));
    $lastAt   = $summary['last_at'] ? \Carbon\Carbon::parse($summary['last_at']) : null;
    $base     = fn (array $extra = []) => request()->url() . '?' . http_build_query(array_filter($extra));
@endphp

<div class="space-y-6">

    {{-- Identity + account actions --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center gap-4">
            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-900 text-lg font-bold text-white">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>
            <div class="min-w-0 flex-1">
                <h2 class="truncate text-xl font-extrabold tracking-tight text-slate-900">{{ $person->name }}</h2>
                <p class="truncate text-sm text-slate-500">{{ $person->email }}</p>
            </div>
            <dl class="flex flex-wrap gap-x-8 gap-y-2 text-sm">
                <div><dt class="text-slate-500">Role</dt><dd class="font-semibold text-slate-900">{{ $roleName }}</dd></div>
                @if (!$isSuper)
                    <div><dt class="text-slate-500">Status</dt><dd class="font-semibold text-slate-900">{{ ucfirst($person->status ?? 'unknown') }}</dd></div>
                    <div><dt class="text-slate-500">Last sign-in</dt><dd class="font-semibold text-slate-900">{{ $person->last_login_at ? $person->last_login_at->diffForHumans() : 'Never' }}</dd></div>
                @endif
                <div><dt class="text-slate-500">Joined</dt><dd class="font-semibold text-slate-900">{{ $person->created_at?->format('d M Y') ?? '–' }}</dd></div>
            </dl>
        </div>

        @if ($canManage)
            <div class="mt-5 border-t border-slate-100 pt-4">
                @include('superadmin.users._actions', [
                    'user'        => $person,
                    'adminRoleId' => $adminRoleId,
                    'size'        => 'md',
                ])
            </div>
        @endif
    </section>

    {{-- Activity KPIs --}}
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
        @include('superadmin.partials.kpi', ['label' => 'Actions, all time', 'value' => $summary['total']])
        @include('superadmin.partials.kpi', ['label' => 'Actions, last 30 days', 'value' => $summary['last_30']])
        @include('superadmin.partials.kpi', ['label' => 'Sign-ins', 'value' => $summary['logins']])
        @include('superadmin.partials.kpi', ['label' => 'Last action', 'value' => $lastAt ? $lastAt->diffForHumans() : 'None yet'])
        @include('superadmin.partials.kpi', ['label' => 'Changes made to this account', 'value' => $summary['on_me']])
    </div>

    {{-- Breakdowns --}}
    <div class="grid gap-6 lg:grid-cols-3">
        @include('superadmin.partials.bars', ['title' => 'Actions by type', 'data' => $byEvent, 'color' => 'bg-slate-800', 'empty' => 'No actions recorded yet.'])
        @include('superadmin.partials.bars', ['title' => 'Records touched', 'data' => $byModel, 'color' => 'bg-brand-500', 'empty' => 'No records changed yet.'])
        @if ($extras['attendance'])
            @include('superadmin.partials.bars', ['title' => 'Attendance record', 'data' => $extras['attendance'], 'color' => 'bg-emerald-500'])
        @elseif ($extras['authored'])
            @include('superadmin.partials.bars', ['title' => 'Created or managed', 'data' => $extras['authored'], 'color' => 'bg-sky-500'])
        @endif
    </div>

    {{-- Student exam activity --}}
    @if ($extras['hybrid']->isNotEmpty() || $extras['exams']->isNotEmpty())
        <div class="grid gap-6 lg:grid-cols-2">
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <h3 class="border-b border-slate-200 px-6 py-4 text-sm font-bold text-slate-900">Hybrid exam attempts</h3>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[420px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr>
                            <th class="px-6 py-2.5">Paper</th><th class="px-6 py-2.5">Status</th><th class="px-6 py-2.5 text-right">Score</th><th class="px-6 py-2.5 text-right">Started</th>
                        </tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($extras['hybrid'] as $h)
                                <tr>
                                    <td class="px-6 py-3 font-medium text-slate-900">{{ $h->paper?->title ?? 'Paper #' . $h->hybrid_exam_paper_id }}</td>
                                    <td class="px-6 py-3 text-slate-600">{{ ucfirst(str_replace('_', ' ', $h->status ?? '–')) }}</td>
                                    <td class="px-6 py-3 text-right tabular-nums">{{ $h->total_score ?? '–' }}</td>
                                    <td class="whitespace-nowrap px-6 py-3 text-right text-slate-500">{{ $h->started_at?->diffForHumans() ?? '–' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">No hybrid attempts.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <h3 class="border-b border-slate-200 px-6 py-4 text-sm font-bold text-slate-900">Staff exam attempts</h3>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[420px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr>
                            <th class="px-6 py-2.5">Exam</th><th class="px-6 py-2.5 text-right">Score</th><th class="px-6 py-2.5 text-right">Completed</th>
                        </tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($extras['exams'] as $x)
                                <tr>
                                    <td class="px-6 py-3 font-medium text-slate-900">{{ $x->exam?->title ?? 'Exam #' . $x->exam_id }}</td>
                                    <td class="px-6 py-3 text-right tabular-nums">{{ $x->score ?? '–' }} / {{ $x->total_questions ?? '–' }}</td>
                                    <td class="whitespace-nowrap px-6 py-3 text-right text-slate-500">{{ $x->completed_at ? \Carbon\Carbon::parse($x->completed_at)->diffForHumans() : 'In progress' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-6 py-8 text-center text-slate-500">No staff exam attempts.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    @endif

    {{-- Timeline --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
            <div class="inline-flex gap-1 rounded-lg bg-slate-100 p-1" role="tablist" aria-label="Timeline scope">
                <a href="{{ $base(['event' => $event]) }}" class="rounded-md px-3 py-1.5 text-sm font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 {{ $scope === 'by' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Done by this account</a>
                <a href="{{ $base(['scope' => 'on', 'event' => $event]) }}" class="rounded-md px-3 py-1.5 text-sm font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 {{ $scope === 'on' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">Done to this account</a>
            </div>

            <form method="GET" class="flex items-center gap-2">
                @if ($scope === 'on')<input type="hidden" name="scope" value="on">@endif
                <label for="event" class="sr-only">Filter by action</label>
                <select id="event" name="event" onchange="this.form.submit()"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                    <option value="">All actions</option>
                    @foreach (['login' => 'Sign-ins', 'logout' => 'Sign-outs', 'created' => 'Created', 'updated' => 'Updated', 'deleted' => 'Deleted', 'request' => 'Requests'] as $v => $label)
                        <option value="{{ $v }}" @selected($event === $v)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Log tools: export, delete selected, clear --}}
        <div class="border-b border-slate-100 bg-slate-50 px-6 py-3">
            @include('superadmin.activity._log-tools', [
                'person' => $person,
                'kind'   => $kind,
                'scope'  => $scope,
                'event'  => $event,
            ])
        </div>

        @include('superadmin.partials.activity-table', ['logs' => $logs, 'showActor' => $scope === 'on', 'selectable' => true])

        @if ($logs->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">{{ $logs->links() }}</div>
        @endif
    </section>
</div>
@endsection