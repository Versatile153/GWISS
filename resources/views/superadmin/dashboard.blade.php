@extends('superadmin.layouts.app')

@section('title', 'System Overview')

@section('content')
@php
    $p = $analytics['people'];
    $a = $analytics['academics'];
    $e = $analytics['exams'];
    $r = $analytics['results'];
    $c = $analytics['content'];
    $l = $analytics['activity'];

    $tabs = [
        'overview'  => 'Overview',
        'people'    => 'People',
        'academics' => 'Academics',
        'exams'     => 'Exams & admissions',
        'results'   => 'Results',
        'content'   => 'Content & messages',
        'activity'  => 'Audit activity',
    ];

    $eventStyles = [
        'created' => ['bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'bg-emerald-500'],
        'updated' => ['bg-sky-50 text-sky-700 ring-sky-600/20',             'bg-sky-500'],
        'deleted' => ['bg-red-50 text-red-700 ring-red-600/20',             'bg-red-500'],
    ];
    $fallback = ['bg-slate-100 text-slate-600 ring-slate-500/20', 'bg-slate-400'];

    $gradeOrder = fn ($arr) => collect($arr)->sortKeys()->all();

    // Charts are drawn lazily when their tab is opened (see script at the bottom).
    $charts = [
        'overview' => [
            ['id' => 'chart-registrations', 'type' => 'bar',  'label' => 'New users',   'labels' => $p['registrations']['labels'], 'values' => $p['registrations']['values'], 'colors' => '#f59e0b'],
            ['id' => 'chart-cbt',           'type' => 'line', 'label' => 'CBT attempts', 'labels' => $e['cbt_trend']['labels'],     'values' => $e['cbt_trend']['values'],     'line' => '#0284c7'],
        ],
        'people' => [
            ['id' => 'chart-roles', 'type' => 'doughnut', 'label' => 'Users', 'labels' => array_keys($p['by_role']), 'values' => array_values($p['by_role']),
             'colors' => ['#0f172a', '#f59e0b', '#0284c7', '#10b981', '#8b5cf6', '#ef4444', '#64748b']],
        ],
        'results' => [
            ['id' => 'chart-grades', 'type' => 'bar', 'label' => 'Entries', 'labels' => array_keys($gradeOrder($r['grades'])), 'values' => array_values($gradeOrder($r['grades'])), 'colors' => '#0f172a'],
        ],
        'activity' => [
            ['id' => 'chart-activity', 'type' => 'line', 'label' => 'Events', 'labels' => $l['trend']['labels'], 'values' => $l['trend']['values'], 'line' => '#d97706'],
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- Headline strip --}}
    <section aria-label="Summary" class="grid overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-3 md:divide-x divide-y md:divide-y-0 divide-slate-200">
        <div class="p-6">
            <p class="text-sm font-medium text-slate-500">Total users</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['total_users']) }}</p>
            <a href="{{ route('superadmin.users.index') }}" class="mt-2 inline-block rounded text-sm font-semibold text-sky-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500">Manage users</a>
        </div>
        <div class="bg-brand-50/60 p-6">
            <p class="text-sm font-medium text-slate-600">Pending applications</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['pending_applications']) }}</p>
            <a href="{{ route('superadmin.admissions.index') }}" class="mt-2 inline-block rounded text-sm font-semibold text-brand-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">Review applications</a>
        </div>
        <div class="p-6">
            <p class="text-sm font-medium text-slate-500">Exams taken today</p>
            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['exams_today']) }}</p>
            <p class="mt-2 text-sm text-slate-500">{{ now()->format('l, j F') }}</p>
        </div>
    </section>

    {{-- Tabs --}}
    <div class="-mx-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
        <div role="tablist" aria-label="Analytics sections" class="inline-flex gap-1 rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
            @foreach ($tabs as $key => $label)
                <button type="button" role="tab" data-tab="{{ $key }}" aria-selected="false"
                        class="whitespace-nowrap rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ============ OVERVIEW ============ --}}
    <div data-panel="overview" class="space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Students',  'value' => $p['students'],  'hint' => number_format($a['classes']) . ' classes'])
            @include('superadmin.partials.kpi', ['label' => 'Staff',     'value' => $p['staff']])
            @include('superadmin.partials.kpi', ['label' => 'Parents',   'value' => $p['parents']])
            @include('superadmin.partials.kpi', ['label' => 'Active in last 7 days', 'value' => $p['active_7d'], 'hint' => 'Users who logged in'])
            @include('superadmin.partials.kpi', ['label' => 'Attendance rate (30 days)', 'value' => $a['attendance_rate'], 'suffix' => '%', 'hint' => number_format($a['attendance_total']) . ' records'])
            @include('superadmin.partials.kpi', ['label' => 'Average result score', 'value' => $r['avg_total'], 'hint' => number_format($r['entries']) . ' result entries'])
            @include('superadmin.partials.kpi', ['label' => 'Hybrid papers open now', 'value' => $e['papers_open'], 'hint' => number_format($e['papers']) . ' papers in total'])
            @include('superadmin.partials.kpi', ['label' => 'Video views', 'value' => $c['video_views'], 'hint' => number_format($c['videos']) . ' videos'])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <h3 class="text-sm font-bold text-slate-900">New users, last 6 months</h3>
                <div class="relative mt-4 h-64"><canvas id="chart-registrations" aria-label="New users per month"></canvas></div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Needs attention</h3>
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($analytics['attention'] as $item)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                            @if (!empty($item['route']) && Route::has($item['route']))
                                <a href="{{ route($item['route']) }}" class="rounded text-slate-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">{{ $item['label'] }}</a>
                            @else
                                <span class="text-slate-700">{{ $item['label'] }}</span>
                            @endif
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold tabular-nums {{ $item['value'] > 0 ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-500' }}">{{ number_format($item['value']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900">CBT attempts, last 14 days</h3>
            <div class="relative mt-4 h-56"><canvas id="chart-cbt" aria-label="CBT attempts per day"></canvas></div>
        </section>
    </div>

    {{-- ============ PEOPLE ============ --}}
    <div data-panel="people" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Users',   'value' => $p['users']])
            @include('superadmin.partials.kpi', ['label' => 'Joined in last 30 days', 'value' => $p['new_30d']])
            @include('superadmin.partials.kpi', ['label' => 'Active in last 7 days',  'value' => $p['active_7d']])
            @include('superadmin.partials.kpi', ['label' => 'Never logged in', 'value' => $p['never_logged'], 'warn' => true])
        </div>
        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Users by role</h3>
                @if (count($p['by_role']))
                    <div class="relative mx-auto mt-4 h-60"><canvas id="chart-roles" aria-label="Users by role"></canvas></div>
                @else
                    <p class="mt-4 text-sm text-slate-500">No roles recorded yet.</p>
                @endif
            </section>
            @include('superadmin.partials.bars', ['title' => 'Account status', 'data' => $p['by_status'], 'color' => 'bg-emerald-500'])
            @include('superadmin.partials.bars', ['title' => 'Staff by department', 'data' => $p['staff_by_dept'], 'color' => 'bg-sky-500'])
        </div>
    </div>

    {{-- ============ ACADEMICS ============ --}}
    <div data-panel="academics" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Classes', 'value' => $a['classes']])
            @include('superadmin.partials.kpi', ['label' => 'Subjects', 'value' => $a['subjects'], 'hint' => number_format($a['subjects_active']) . ' active'])
            @include('superadmin.partials.kpi', ['label' => 'Assignments', 'value' => $a['assignments'], 'hint' => number_format($a['assignments_due']) . ' not yet due'])
            @include('superadmin.partials.kpi', ['label' => 'Lesson plans', 'value' => $a['lesson_plans']])
            @include('superadmin.partials.kpi', ['label' => 'Learning resources', 'value' => $a['resources']])
            @include('superadmin.partials.kpi', ['label' => 'Attendance rate (30 days)', 'value' => $a['attendance_rate'], 'suffix' => '%'])
        </div>
        <div class="grid gap-6 lg:grid-cols-3">
            @include('superadmin.partials.bars', ['title' => 'Largest classes (students)', 'data' => $a['class_sizes'], 'color' => 'bg-slate-800'])
            @include('superadmin.partials.bars', ['title' => 'Attendance, last 30 days', 'data' => $a['attendance'], 'color' => 'bg-emerald-500', 'empty' => 'No attendance marked in the last 30 days.'])
            @include('superadmin.partials.bars', ['title' => 'Lesson plans by status', 'data' => $a['lessons_by_status'], 'color' => 'bg-violet-500'])
            @include('superadmin.partials.bars', ['title' => 'Resources by file type', 'data' => $a['resources_by_type'], 'color' => 'bg-sky-500'])
        </div>
    </div>

    {{-- ============ EXAMS & ADMISSIONS ============ --}}
    <div data-panel="exams" class="hidden space-y-6">
        <div>
            <h3 class="mb-3 text-sm font-bold text-slate-900">Hybrid exam papers</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @include('superadmin.partials.kpi', ['label' => 'Papers', 'value' => $e['papers'], 'hint' => number_format($e['papers_open']) . ' open now'])
                @include('superadmin.partials.kpi', ['label' => 'Questions', 'value' => $e['paper_questions']])
                @include('superadmin.partials.kpi', ['label' => 'Attempts', 'value' => $e['attempts'], 'hint' => number_format($e['attempts_today']) . ' today'])
                @include('superadmin.partials.kpi', ['label' => 'Average total score', 'value' => $e['avg_total_score'], 'hint' => $e['avg_minutes'] ? 'Average time ' . $e['avg_minutes'] . ' min' : null])
                @include('superadmin.partials.kpi', ['label' => 'Theory answers awaiting grading', 'value' => $e['awaiting_grading'], 'warn' => true])
                @include('superadmin.partials.kpi', ['label' => 'Flagged answers', 'value' => $e['flagged_answers'], 'warn' => true])
            </div>
            <div class="mt-4 grid gap-6 lg:grid-cols-4">
                @include('superadmin.partials.bars', ['title' => 'Papers by status', 'data' => $e['papers_by_status'], 'color' => 'bg-brand-500'])
                @include('superadmin.partials.bars', ['title' => 'Attempts by status', 'data' => $e['attempts_by_status'], 'color' => 'bg-sky-500'])
                @include('superadmin.partials.bars', ['title' => 'Question types', 'data' => $e['question_types'], 'color' => 'bg-violet-500'])
                @include('superadmin.partials.bars', ['title' => 'Proctoring events', 'data' => $e['audit_events'], 'color' => 'bg-red-500', 'empty' => 'No proctoring events logged.'])
            </div>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-bold text-slate-900">Staff exams and CBT</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @include('superadmin.partials.kpi', ['label' => 'Staff exams', 'value' => $e['exams'], 'hint' => number_format($e['exam_questions']) . ' questions'])
                @include('superadmin.partials.kpi', ['label' => 'Attempts', 'value' => $e['exam_attempts'], 'hint' => number_format($e['exam_completed']) . ' completed'])
                @include('superadmin.partials.kpi', ['label' => 'Average score', 'value' => $e['exam_avg_pct'], 'suffix' => '%'])
                @include('superadmin.partials.kpi', ['label' => 'CBT attempts', 'value' => $e['cbt_total']])
            </div>
            <div class="mt-4 grid gap-6 lg:grid-cols-3">
                @include('superadmin.partials.bars', ['title' => 'Staff exams by status', 'data' => $e['exams_by_status'], 'color' => 'bg-brand-500'])
            </div>
        </div>

        <div>
            <h3 class="mb-3 text-sm font-bold text-slate-900">Entrance exams and applications</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @include('superadmin.partials.kpi', ['label' => 'Entrance exams', 'value' => $e['entrance_exams'], 'hint' => number_format($e['entrance_active']) . ' active'])
                @include('superadmin.partials.kpi', ['label' => 'Upcoming sittings', 'value' => $e['entrance_upcoming']])
                @include('superadmin.partials.kpi', ['label' => 'Applications', 'value' => $e['applications']])
            </div>
            <div class="mt-4 grid gap-6 lg:grid-cols-3">
                @include('superadmin.partials.bars', ['title' => 'Applications by status', 'data' => $e['applications_by_status'], 'color' => 'bg-emerald-500'])
            </div>
        </div>
    </div>

    {{-- ============ RESULTS ============ --}}
    <div data-panel="results" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Result sheets', 'value' => $r['sheets']])
            @include('superadmin.partials.kpi', ['label' => 'Subject entries', 'value' => $r['entries'], 'hint' => 'Average total ' . ($r['avg_total'] ?? '–')])
            @include('superadmin.partials.kpi', ['label' => 'Mid-term results', 'value' => $r['midterm'], 'hint' => $r['midterm_avg'] !== null ? 'Average ' . $r['midterm_avg'] . '%' : null])
            @include('superadmin.partials.kpi', ['label' => 'Grade bands defined', 'value' => $r['grade_bands']])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <h3 class="text-sm font-bold text-slate-900">Grade distribution (all entries)</h3>
                @if (count($r['grades']))
                    <div class="relative mt-4 h-60"><canvas id="chart-grades" aria-label="Grade distribution"></canvas></div>
                @else
                    <p class="mt-4 text-sm text-slate-500">No graded entries yet.</p>
                @endif
            </section>
            @include('superadmin.partials.bars', ['title' => 'Entry source', 'data' => $r['sources'], 'color' => 'bg-slate-800'])
            @include('superadmin.partials.bars', ['title' => 'Strongest subjects (average total)', 'data' => $r['top_subjects'], 'color' => 'bg-emerald-500'])
            @include('superadmin.partials.bars', ['title' => 'Weakest subjects (average total)', 'data' => $r['low_subjects'], 'color' => 'bg-red-400'])
            @include('superadmin.partials.bars', ['title' => 'Mid-term grades', 'data' => $r['midterm_grades'], 'color' => 'bg-violet-500'])
        </div>

        <div>
            <h3 class="mb-3 text-sm font-bold text-slate-900">Result cards</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
                @include('superadmin.partials.kpi', ['label' => 'Issued', 'value' => $r['cards']])
                @include('superadmin.partials.kpi', ['label' => 'Used at least once', 'value' => $r['cards_used']])
                @include('superadmin.partials.kpi', ['label' => 'Fully used', 'value' => $r['cards_exhausted']])
                @include('superadmin.partials.kpi', ['label' => 'Expired', 'value' => $r['cards_expired'], 'warn' => true])
                @include('superadmin.partials.kpi', ['label' => 'Total views', 'value' => $r['card_views']])
            </div>
        </div>
    </div>

    {{-- ============ CONTENT & MESSAGES ============ --}}
    <div data-panel="content" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Videos', 'value' => $c['videos'], 'hint' => number_format($c['videos_featured']) . ' featured'])
            @include('superadmin.partials.kpi', ['label' => 'Pending approval', 'value' => $c['videos_pending'], 'warn' => true])
            @include('superadmin.partials.kpi', ['label' => 'Views', 'value' => $c['video_views']])
            @include('superadmin.partials.kpi', ['label' => 'Likes', 'value' => $c['video_likes']])
            @include('superadmin.partials.kpi', ['label' => 'Contact messages', 'value' => $c['messages']])
            @include('superadmin.partials.kpi', ['label' => 'Unread messages', 'value' => $c['messages_unread'], 'warn' => true])
            @include('superadmin.partials.kpi', ['label' => 'Roles / permissions', 'value' => $c['roles'] . ' / ' . $c['permissions']])
            @include('superadmin.partials.kpi', ['label' => 'Settings / page content', 'value' => $c['settings'] . ' / ' . $c['pages_content']])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @include('superadmin.partials.bars', ['title' => 'Videos by status', 'data' => $c['videos_status'], 'color' => 'bg-brand-500'])
            @include('superadmin.partials.bars', ['title' => 'Messages by department', 'data' => $c['messages_dept'], 'color' => 'bg-sky-500'])

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Most watched videos</h3>
                @forelse ($c['top_videos'] as $v)
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 py-2.5 text-sm last:border-0">
                        <span class="min-w-0 truncate text-slate-700" title="{{ $v['title'] }}">{{ $v['title'] }}</span>
                        <span class="shrink-0 tabular-nums text-slate-500">{{ number_format($v['views']) }} views</span>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-slate-500">No videos uploaded yet.</p>
                @endforelse
            </section>
        </div>
    </div>

    {{-- ============ AUDIT ACTIVITY ============ --}}
    <div data-panel="activity" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Events recorded', 'value' => $l['total']])
            @include('superadmin.partials.kpi', ['label' => 'Last 24 hours', 'value' => $l['last_24h']])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                <h3 class="text-sm font-bold text-slate-900">Events per day, last 14 days</h3>
                <div class="relative mt-4 h-60"><canvas id="chart-activity" aria-label="Audit events per day"></canvas></div>
            </section>
            @include('superadmin.partials.bars', ['title' => 'Events by type (30 days)', 'data' => $l['by_event'], 'color' => 'bg-slate-800'])
            @include('superadmin.partials.bars', ['title' => 'Most changed records', 'data' => $l['by_model'], 'color' => 'bg-brand-500'])
        </div>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-4">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60 motion-reduce:animate-none"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    </span>
                    <h3 class="text-base font-bold text-slate-900">Live system activity</h3>
                </div>
                <a href="{{ route('superadmin.audit') }}" class="rounded text-sm font-semibold text-brand-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">View all logs</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                        <tr>
                            <th scope="col" class="px-6 py-3">Actor</th>
                            <th scope="col" class="px-6 py-3">Action</th>
                            <th scope="col" class="px-6 py-3">Record</th>
                            <th scope="col" class="px-6 py-3 text-right">When</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentActivity as $log)
                            @php
                                $actor = $log->causer?->name ?? 'System';
                                [$badge, $dot] = $eventStyles[$log->event] ?? $fallback;
                            @endphp
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $log->causer ? 'bg-slate-900 text-white' : 'bg-slate-200 text-slate-600' }}">{{ mb_strtoupper(mb_substr($actor, 0, 1)) }}</span>
                                        <span class="font-semibold text-slate-900">{{ $actor }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $badge }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>{{ ucfirst($log->event) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700">
                                    {{ class_basename($log->subject_type) }}
                                    <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-slate-500">#{{ $log->subject_id }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-right text-slate-500">
                                    <time datetime="{{ $log->created_at->toIso8601String() }}" title="{{ $log->created_at->format('d M Y, H:i:s') }}">{{ $log->created_at->diffForHumans() }}</time>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-14 text-center">
                                    <p class="font-semibold text-slate-700">No activity yet</p>
                                    <p class="mt-1 text-slate-500">Changes to users, applications and exams will appear here as they happen.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const charts = @json($charts);
    const made = {};

    function drawCharts(tab) {
        (charts[tab] || []).forEach((c) => {
            const el = document.getElementById(c.id);
            if (!el || made[c.id]) return;
            const ring = c.type === 'doughnut';
            made[c.id] = new Chart(el, {
                type: c.type,
                data: {
                    labels: c.labels,
                    datasets: [{
                        label: c.label,
                        data: c.values,
                        backgroundColor: c.colors || 'rgba(245,158,11,.15)',
                        borderColor: c.line || '#d97706',
                        borderWidth: c.type === 'line' ? 2 : 0,
                        tension: 0.35,
                        fill: c.type === 'line',
                        borderRadius: 4,
                        pointRadius: c.type === 'line' ? 2 : 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: ring, position: 'bottom' } },
                    scales: ring ? {} : {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
                        x: { grid: { display: false } },
                    },
                },
            });
        });
    }

    const tabButtons = [...document.querySelectorAll('[data-tab]')];
    const panels = [...document.querySelectorAll('[data-panel]')];

    function showTab(name) {
        if (!panels.some((p) => p.dataset.panel === name)) name = 'overview';
        tabButtons.forEach((t) => {
            const on = t.dataset.tab === name;
            t.setAttribute('aria-selected', on);
            t.classList.toggle('bg-slate-900', on);
            t.classList.toggle('text-white', on);
            t.classList.toggle('text-slate-600', !on);
        });
        panels.forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== name));
        drawCharts(name);
        history.replaceState(null, '', '#' + name);
    }

    tabButtons.forEach((t) => t.addEventListener('click', () => showTab(t.dataset.tab)));
    showTab(location.hash.slice(1) || 'overview');
</script>
@endpush