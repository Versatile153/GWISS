@extends('superadmin.layouts.app')

@section('title', 'System Overview')

@push('styles')
<style>
    /* ---------- GWISS crest tokens ---------- */
    :root{
        --gw-navy:#06304F; --gw-navy-deep:#041F36; --gw-navy-lift:#0B4270;
        --gw-crimson:#9B0E16; --gw-crimson-deep:#7A0A11;
        --gw-flame:#F58A2E; --gw-ember:#D6282B;
        --gw-silver:#B9BEC6; --gw-line:#E3E8EF;
    }

    /* ---------- Hero (the crest, as a banner) ---------- */
    .hero{position:relative;isolation:isolate;overflow:hidden;border-radius:18px;color:#fff;
          background:linear-gradient(160deg,#08385C 0%,var(--gw-navy) 48%,var(--gw-navy-deep) 100%);
          box-shadow:0 22px 44px -28px rgba(4,31,54,.75)}
    .hero::after{content:'';position:absolute;left:0;right:0;bottom:0;height:5px;
                 background:var(--gw-crimson);box-shadow:0 -1px 0 rgba(185,190,198,.45)}
    .hero-rings{position:absolute;z-index:-1;right:-120px;top:-170px;width:460px;height:460px;pointer-events:none}
    .hero-top{display:flex;align-items:center;gap:16px;padding:26px 28px 22px}
    .hero-mark{flex:none;width:54px;height:54px;border-radius:9999px;background:#fff;
               box-shadow:0 0 0 3px var(--gw-crimson),0 0 0 5px rgba(255,255,255,.12);
               display:grid;place-items:center}
    .hero h2{margin:0;font-family:'Fraunces',Georgia,serif;font-size:1.75rem;font-weight:600;
             letter-spacing:-.01em;line-height:1.15}
    .hero-sub{margin:3px 0 0;font-size:.875rem;color:var(--gw-silver)}
    .motto{margin-left:auto;flex:none;padding:7px 26px;background:var(--gw-crimson);color:#fff;
           font-family:'Fraunces',Georgia,serif;font-style:italic;font-size:.9rem;letter-spacing:.04em;
           clip-path:polygon(0 0,100% 0,calc(100% - 11px) 50%,100% 100%,0 100%,11px 50%);
           filter:drop-shadow(0 1px 0 rgba(0,0,0,.25))}
    .hero-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid rgba(255,255,255,.1);
                padding-bottom:5px}
    .hero-stat{padding:20px 28px 26px}
    .hero-stat + .hero-stat{border-left:1px solid rgba(255,255,255,.1)}
    .hero-stat--alert{background:rgba(155,14,22,.9)}
    .hero-label{margin:0;font-size:.875rem;font-weight:500;color:var(--gw-silver)}
    .hero-stat--alert .hero-label{color:rgba(255,255,255,.82)}
    .hero-num{margin:4px 0 0;font-family:'Fraunces',Georgia,serif;font-size:2.6rem;font-weight:600;
              line-height:1.1;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
    .hero-link{display:inline-block;margin-top:12px;font-size:.875rem;font-weight:600;border-radius:4px;
               background:none;border:0;padding:0;cursor:pointer}
    .hero-stat .hero-link{color:var(--gw-flame)}
    .hero-stat--alert .hero-link{color:#fff;text-decoration:underline;text-decoration-color:rgba(255,255,255,.4);text-underline-offset:4px}
    .hero-link:hover{text-decoration:underline}
    .hero-link:focus-visible{outline:2px solid var(--gw-flame);outline-offset:3px}
    .hero-date{margin:12px 0 0;font-size:.875rem;color:var(--gw-silver)}

    @media (max-width:767px){
        .hero-top{padding:22px 20px 18px}
        .motto{display:none}
        .hero-stats{grid-template-columns:1fr}
        .hero-stat{padding:16px 20px 20px}
        .hero-stat + .hero-stat{border-left:0;border-top:1px solid rgba(255,255,255,.1)}
        .hero-rings{opacity:.5}
    }

    /* ---------- Quick links ---------- */
    .qa{display:flex;flex-wrap:wrap;gap:8px}
    .qa a{display:inline-flex;align-items:center;min-height:38px;padding:7px 14px;border-radius:10px;
          background:#fff;border:1px solid var(--gw-line);font-size:.875rem;font-weight:600;color:var(--gw-navy);
          transition:border-color .15s,background-color .15s}
    .qa a:hover{border-color:var(--gw-navy);background:#F1F4F8}
    .qa a:focus-visible{outline:2px solid var(--gw-crimson);outline-offset:2px}

    /* ---------- Tabs ---------- */
    .tabbar{display:inline-flex;gap:2px;padding:4px;background:#fff;border:1px solid var(--gw-line);
            border-radius:12px;box-shadow:0 1px 2px rgba(6,48,79,.05)}
    .tab{position:relative;white-space:nowrap;padding:8px 14px;border-radius:8px;font-size:.875rem;
         font-weight:600;color:#475569;transition:background-color .15s,color .15s}
    .tab:hover{background:#F1F4F8}
    .tab:focus-visible{outline:2px solid var(--gw-crimson);outline-offset:1px}
    .tab.is-active{background:var(--gw-navy);color:#fff}
    .tab.is-active::after{content:'';position:absolute;left:14px;right:14px;bottom:3px;height:2px;
                          border-radius:2px;background:var(--gw-flame)}

    /* ---------- Panels ---------- */
    .panel{background:#fff;border:1px solid var(--gw-line);border-radius:14px;padding:20px;
           box-shadow:0 1px 2px rgba(6,48,79,.04),0 6px 20px -14px rgba(6,48,79,.14)}
    .panel-title{font-size:.9rem;font-weight:700;color:var(--gw-navy);margin:0}
    .group-title{display:flex;align-items:center;gap:10px;margin:0 0 14px;
                 font-family:'Fraunces',Georgia,serif;font-size:1.15rem;font-weight:600;color:var(--gw-navy)}
    .group-title::before{content:'';width:4px;height:1.1em;border-radius:4px;
                         background:linear-gradient(180deg,var(--gw-flame),var(--gw-crimson))}
    [data-panel]:focus-visible{outline:3px solid rgba(155,14,22,.3);outline-offset:6px;border-radius:12px}

    /* ---------- Needs attention ---------- */
    .attn li{position:relative;padding-left:14px}
    .attn li::before{content:'';position:absolute;left:0;top:50%;width:4px;height:4px;margin-top:-2px;
                     border-radius:9999px;background:var(--gw-silver)}
    .attn li.is-open::before{background:var(--gw-flame);box-shadow:0 0 0 3px rgba(245,138,46,.22)}

    /* ---------- Insights ---------- */
    .insights li{position:relative;padding:9px 0 9px 18px;font-size:.9rem;line-height:1.45;color:#334155}
    .insights li::before{content:'';position:absolute;left:0;top:1.05em;width:8px;height:8px;border-radius:9999px;background:var(--gw-navy-lift)}
    .insights li.tone-warn::before{background:var(--gw-flame);box-shadow:0 0 0 3px rgba(245,138,46,.22)}
    .insights li.tone-good::before{background:#10b981}

    /* ---------- Review queue ---------- */
    .qrow{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #EEF1F5}
    .qrow:last-child{border-bottom:0}
    .act{min-height:34px;padding:6px 14px;border-radius:8px;font-size:.8rem;font-weight:600;border:1px solid transparent;cursor:pointer;
         transition:background-color .15s,border-color .15s}
    .act:focus-visible{outline:2px solid var(--gw-crimson);outline-offset:2px}
    .act-yes{background:var(--gw-navy);color:#fff}
    .act-yes:hover{background:var(--gw-navy-lift)}
    .act-no{background:#fff;border-color:#e2c4c6;color:var(--gw-crimson)}
    .act-no:hover{background:#FBEFF0;border-color:var(--gw-crimson)}

    /* ---------- Share bars ---------- */
    .share-track{height:8px;border-radius:9999px;background:#EEF1F5;overflow:hidden}
    .share-fill{height:100%;border-radius:9999px;background:var(--gw-navy)}
</style>
@endpush

@section('content')
@php
    $p = $analytics['people'];
    $a = $analytics['academics'];
    $e = $analytics['exams'];
    $r = $analytics['results'];
    $c = $analytics['content'];
    $l = $analytics['activity'];
    $t = $analytics['trends'];
    $insights = $analytics['insights'];

    $tabs = [
        'overview'  => 'Overview',
        'trends'    => 'Trends',
        'people'    => 'People',
        'academics' => 'Academics',
        'exams'     => 'Exams & admissions',
        'results'   => 'Results',
        'content'   => 'Content & messages',
        'activity'  => 'Audit activity',
    ];

    $eventStyles = [
        'created' => ['bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'bg-emerald-500'],
        'updated' => ['bg-navy/5 text-navy-700 ring-navy/20',               'bg-navy-700'],
        'deleted' => ['bg-crimson-50 text-crimson-700 ring-crimson/25',     'bg-crimson'],
    ];
    $fallback = ['bg-slate-100 text-slate-600 ring-slate-500/20', 'bg-slate-400'];

    $gradeOrder = fn ($arr) => collect($arr)->sortKeys()->all();

    // Crest palette: navy, crimson, flame, silver, plus supporting tones
    $palette = ['#06304F', '#9B0E16', '#F58A2E', '#B9BEC6', '#0B4270', '#C9434B', '#64748b'];

    // Bars: navy, with the highest bar picked out in crimson
    $peak = fn (array $vals) => collect($vals)->values()->map(fn ($v) => $v === max($vals) && $v > 0 ? '#9B0E16' : '#06304F')->all();

    // Registrations: the latest month picked out in crimson
    $regValues = $p['registrations']['values'];
    $regColors = collect($regValues)->values()->map(fn ($v, $i) => $i === count($regValues) - 1 ? '#9B0E16' : '#06304F')->all();

    // Charts are drawn lazily when their tab is opened (see script at the bottom).
    $charts = [
        'overview' => [
            ['id' => 'chart-registrations', 'type' => 'bar',  'label' => 'New users',    'labels' => $p['registrations']['labels'], 'values' => $regValues,                'colors' => $regColors],
            ['id' => 'chart-cbt',           'type' => 'line', 'label' => 'CBT attempts', 'labels' => $e['cbt_trend']['labels'],     'values' => $e['cbt_trend']['values'], 'line' => '#0B4270'],
        ],
        'trends' => [
            ['id' => 'chart-attendance', 'type' => 'line', 'label' => 'Attendance %', 'labels' => $t['attendance_weekly']['labels'], 'values' => $t['attendance_weekly']['values'], 'line' => '#06304F'],
            ['id' => 'chart-hours',      'type' => 'bar',  'label' => 'Events',       'labels' => $t['busy_hours']['labels'],        'values' => $t['busy_hours']['values'],        'colors' => $peak($t['busy_hours']['values'])],
        ],
        'people' => [
            ['id' => 'chart-roles', 'type' => 'doughnut', 'label' => 'Users', 'labels' => array_keys($p['by_role']), 'values' => array_values($p['by_role']), 'colors' => $palette],
        ],
        'results' => [
            ['id' => 'chart-grades', 'type' => 'bar', 'label' => 'Entries', 'labels' => array_keys($gradeOrder($r['grades'])), 'values' => array_values($gradeOrder($r['grades'])), 'colors' => '#06304F'],
        ],
        'activity' => [
            ['id' => 'chart-activity', 'type' => 'line', 'label' => 'Events', 'labels' => $l['trend']['labels'], 'values' => $l['trend']['values'], 'line' => '#9B0E16'],
        ],
    ];

    // The super admin signs in on its own guard, so read the name from that guard.
    $admin     = \Illuminate\Support\Facades\Auth::guard('super_admin')->user();
    $hour      = now()->hour;
    $greeting  = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = \Illuminate\Support\Str::of($admin?->name ?? '')->trim()->before(' ')->toString();

    // Inline decisions only appear once the quick-action routes are registered.
    $canAct = \Illuminate\Support\Facades\Route::has('superadmin.quick.applications.decide')
           && \Illuminate\Support\Facades\Route::has('superadmin.quick.videos.decide');

    $quickLinks = collect([
        ['superadmin.users.index',      'Manage users'],
        ['superadmin.admissions.index', 'Review admissions'],
        ['messages.index',              'Open messages'],
        ['superadmin.activity.index',   'Account activity'],
        ['superadmin.audit',            'Audit trails'],
    ])->filter(fn ($q) => \Illuminate\Support\Facades\Route::has($q[0]));

    $appLabel = fn ($m) => data_get($m, 'full_name')
        ?: data_get($m, 'name')
        ?: (trim(data_get($m, 'first_name', '') . ' ' . data_get($m, 'last_name', '')) ?: 'Application #' . $m->getKey());

    // "+12% vs previous period" style hints
    $delta = fn ($now, $prev) => $prev > 0
        ? (($now >= $prev ? '+' : '-') . abs((int) round(($now - $prev) / $prev * 100)) . '% vs previous period')
        : null;

    $appsTotal = max(1, array_sum($e['applications_by_status']));
@endphp

<div class="space-y-6">

    {{-- Hero: the crest as a banner --}}
    <section class="hero" aria-label="Summary">
        <svg class="hero-rings" viewBox="0 0 460 460" fill="none" aria-hidden="true">
            <circle cx="230" cy="230" r="214" stroke="#9B0E16" stroke-width="16"/>
            <circle cx="230" cy="230" r="180" stroke="#FFFFFF" stroke-opacity=".10" stroke-width="2"/>
            <circle cx="230" cy="230" r="150" stroke="#9B0E16" stroke-opacity=".55" stroke-width="6"/>
            <circle cx="230" cy="230" r="118" stroke="#B9BEC6" stroke-opacity=".18" stroke-width="2"/>
        </svg>

        <div class="hero-top">
            <span class="hero-mark" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24">
                    <defs>
                        <linearGradient id="flameGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#F58A2E"/>
                            <stop offset="1" stop-color="#D6282B"/>
                        </linearGradient>
                    </defs>
                    <path fill="url(#flameGrad)" d="M12 1.5c.9 3.6 5.6 5.6 5.6 11a5.6 5.6 0 0 1-11.2 0c0-2.1 1-3.7 2.2-4.8.2 1.6 1 2.6 2.1 2.8C10.2 7.7 10 4.4 12 1.5z"/>
                </svg>
            </span>
            <div class="min-w-0">
                <h2>{{ $greeting }}{{ $firstName !== '' ? ', ' . $firstName : '' }}</h2>
                <p class="hero-sub">System overview for God's Wisdom International Secondary School</p>
            </div>
            <span class="motto" aria-hidden="true">In God we trust</span>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <p class="hero-label">Total users</p>
                <p class="hero-num">{{ number_format($stats['total_users']) }}</p>
                <a href="{{ route('superadmin.users.index') }}" class="hero-link">Manage users</a>
            </div>
            <div class="hero-stat hero-stat--alert">
                <p class="hero-label">Pending applications</p>
                <p class="hero-num">{{ number_format($stats['pending_applications']) }}</p>
                <a href="{{ route('superadmin.admissions.index') }}" class="hero-link">Review applications</a>
            </div>
            <div class="hero-stat">
                <p class="hero-label">Exams taken today</p>
                <p class="hero-num">{{ number_format($stats['exams_today']) }}</p>
                <p class="hero-date">{{ now()->format('l, j F Y') }}</p>
                @if ($canAct)
                    <form method="POST" action="{{ route('superadmin.dashboard.refresh') }}">
                        @csrf
                        <button type="submit" class="hero-link" title="Figures are recalculated every minute">Refresh figures</button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    {{-- Quick links --}}
    @if ($quickLinks->isNotEmpty())
        <nav class="qa" aria-label="Quick links">
            @foreach ($quickLinks as [$routeName, $label])
                <a href="{{ route($routeName) }}">{{ $label }}</a>
            @endforeach
        </nav>
    @endif

    {{-- Tabs --}}
    <div class="sticky top-0 z-10 -mx-4 bg-[#F4F6F9]/90 px-4 py-2 backdrop-blur sm:mx-0 sm:px-0">
        <div class="overflow-x-auto">
            <div role="tablist" aria-label="Analytics sections" class="tabbar">
                @foreach ($tabs as $key => $label)
                    <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}" aria-controls="panel-{{ $key }}" aria-selected="false" tabindex="-1" class="tab">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ============ OVERVIEW ============ --}}
    <div data-panel="overview" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" tabindex="0" class="space-y-6">

        {{-- Decide here: live review queues --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <section class="panel">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="panel-title">Applications to decide</h3>
                    <a href="{{ route('superadmin.admissions.index') }}" class="rounded text-sm font-semibold text-crimson hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson">See all</a>
                </div>
                <div class="mt-2">
                    @forelse ($queues['applications'] as $app)
                        <div class="qrow">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $appLabel($app) }}</p>
                                <p class="text-xs text-slate-500">Submitted {{ $app->created_at?->diffForHumans() }}</p>
                            </div>
                            @if ($canAct)
                                <form method="POST" action="{{ route('superadmin.quick.applications.decide', $app) }}" class="flex shrink-0 gap-2">
                                    @csrf
                                    <button type="submit" name="decision" value="approve" class="act act-yes">Approve</button>
                                    <button type="submit" name="decision" value="decline" class="act act-no" onclick="return confirm('Decline this application?')">Decline</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-500">Nothing waiting. New applications will appear here.</p>
                    @endforelse
                </div>
            </section>

            <section class="panel">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="panel-title">Videos to review</h3>
                    @if (\Illuminate\Support\Facades\Route::has('superadmin.records.index'))
                        <span class="text-xs text-slate-500">{{ number_format($c['videos_pending']) }} pending</span>
                    @endif
                </div>
                <div class="mt-2">
                    @forelse ($queues['videos'] as $video)
                        <div class="qrow">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800" title="{{ $video->title }}">{{ $video->title }}</p>
                                <p class="text-xs text-slate-500">Uploaded {{ $video->created_at?->diffForHumans() }}</p>
                            </div>
                            @if ($canAct)
                                <form method="POST" action="{{ route('superadmin.quick.videos.decide', $video) }}" class="flex shrink-0 gap-2">
                                    @csrf
                                    <button type="submit" name="decision" value="approve" class="act act-yes">Approve</button>
                                    <button type="submit" name="decision" value="decline" class="act act-no" onclick="return confirm('Reject this video?')">Reject</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-sm text-slate-500">No videos waiting for approval.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="panel lg:col-span-2">
                <h3 class="panel-title">What the numbers say</h3>
                @if (count($insights))
                    <ul class="insights mt-2 divide-y divide-slate-100">
                        @foreach ($insights as $i)
                            <li class="tone-{{ $i['tone'] }}">{{ $i['text'] }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-slate-500">Not enough activity yet to draw comparisons.</p>
                @endif
            </section>

            <section class="panel">
                <h3 class="panel-title">Needs attention</h3>
                <ul class="attn mt-3 divide-y divide-slate-100">
                    @foreach ($analytics['attention'] as $item)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm {{ $item['value'] > 0 ? 'is-open' : '' }}">
                            @if (!empty($item['route']) && Route::has($item['route']))
                                <a href="{{ route($item['route']) }}" class="rounded text-slate-700 hover:text-crimson hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson">{{ $item['label'] }}</a>
                            @else
                                <span class="text-slate-700">{{ $item['label'] }}</span>
                            @endif
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold tabular-nums {{ $item['value'] > 0 ? 'bg-crimson text-white' : 'bg-slate-100 text-slate-500' }}">{{ number_format($item['value']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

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
            <section class="panel lg:col-span-2">
                <h3 class="panel-title">New users, last 6 months</h3>
                <div class="relative mt-4 h-64"><canvas id="chart-registrations" role="img" aria-label="New users per month"></canvas></div>
            </section>
            <section class="panel">
                <h3 class="panel-title">CBT attempts, last 14 days</h3>
                <div class="relative mt-4 h-64"><canvas id="chart-cbt" role="img" aria-label="CBT attempts per day"></canvas></div>
            </section>
        </div>
    </div>

    {{-- ============ TRENDS ============ --}}
    <div data-panel="trends" id="panel-trends" role="tabpanel" aria-labelledby="tab-trends" tabindex="0" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'New accounts (30 days)', 'value' => $p['new_30d'], 'hint' => $delta($p['new_30d'], $t['new_prev_30d'])])
            @include('superadmin.partials.kpi', ['label' => 'CBT attempts (7 days)', 'value' => $t['cbt_7d'], 'hint' => $delta($t['cbt_7d'], $t['cbt_prev_7d'])])
            @include('superadmin.partials.kpi', ['label' => 'Attendance rate (30 days)', 'value' => $a['attendance_rate'], 'suffix' => '%', 'hint' => $t['attendance_prev'] !== null ? 'Previous 30 days: ' . $t['attendance_prev'] . '%' : null])
            @include('superadmin.partials.kpi', ['label' => 'Not logged in for 30 days', 'value' => $t['dormant_30d'], 'warn' => true, 'hint' => $p['users'] ? round($t['dormant_30d'] / $p['users'] * 100) . '% of all accounts' : null])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="panel lg:col-span-2">
                <h3 class="panel-title">Weekly attendance rate, last 8 weeks</h3>
                <div class="relative mt-4 h-60"><canvas id="chart-attendance" role="img" aria-label="Attendance rate per week"></canvas></div>
            </section>
            @include('superadmin.partials.bars', ['title' => 'Most active accounts (30 days)', 'data' => $t['top_actors'], 'color' => 'bg-navy', 'empty' => 'No account activity recorded yet.'])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="panel lg:col-span-2">
                <h3 class="panel-title">When the system is busiest (events by hour, last 14 days)</h3>
                <div class="relative mt-4 h-60"><canvas id="chart-hours" role="img" aria-label="Audit events by hour of day"></canvas></div>
            </section>

            <section class="panel">
                <h3 class="panel-title">Where applications stand</h3>
                @forelse ($e['applications_by_status'] as $status => $count)
                    @php $share = (int) round($count / $appsTotal * 100); @endphp
                    <div class="mt-4 first:mt-3">
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="text-slate-700">{{ ucfirst((string) $status) }}</span>
                            <span class="tabular-nums text-slate-500">{{ number_format($count) }} ({{ $share }}%)</span>
                        </div>
                        <div class="share-track mt-1.5"><div class="share-fill" style="width: {{ $share }}%"></div></div>
                    </div>
                @empty
                    <p class="mt-4 text-sm text-slate-500">No applications yet.</p>
                @endforelse
            </section>
        </div>
    </div>

    {{-- ============ PEOPLE ============ --}}
    <div data-panel="people" id="panel-people" role="tabpanel" aria-labelledby="tab-people" tabindex="0" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Users',   'value' => $p['users']])
            @include('superadmin.partials.kpi', ['label' => 'Joined in last 30 days', 'value' => $p['new_30d'], 'hint' => $delta($p['new_30d'], $t['new_prev_30d'])])
            @include('superadmin.partials.kpi', ['label' => 'Active in last 7 days',  'value' => $p['active_7d']])
            @include('superadmin.partials.kpi', ['label' => 'Never logged in', 'value' => $p['never_logged'], 'warn' => true])
        </div>
        <div class="grid gap-6 lg:grid-cols-3">
            <section class="panel">
                <h3 class="panel-title">Users by role</h3>
                @if (count($p['by_role']))
                    <div class="relative mx-auto mt-4 h-60"><canvas id="chart-roles" role="img" aria-label="Users by role"></canvas></div>
                @else
                    <p class="mt-4 text-sm text-slate-500">No roles recorded yet.</p>
                @endif
            </section>
            @include('superadmin.partials.bars', ['title' => 'Account status', 'data' => $p['by_status'], 'color' => 'bg-emerald-500'])
            @include('superadmin.partials.bars', ['title' => 'Staff by department', 'data' => $p['staff_by_dept'], 'color' => 'bg-navy-700'])
        </div>
    </div>

    {{-- ============ ACADEMICS ============ --}}
    <div data-panel="academics" id="panel-academics" role="tabpanel" aria-labelledby="tab-academics" tabindex="0" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Classes', 'value' => $a['classes']])
            @include('superadmin.partials.kpi', ['label' => 'Subjects', 'value' => $a['subjects'], 'hint' => number_format($a['subjects_active']) . ' active'])
            @include('superadmin.partials.kpi', ['label' => 'Assignments', 'value' => $a['assignments'], 'hint' => number_format($a['assignments_due']) . ' not yet due'])
            @include('superadmin.partials.kpi', ['label' => 'Lesson plans', 'value' => $a['lesson_plans']])
            @include('superadmin.partials.kpi', ['label' => 'Learning resources', 'value' => $a['resources']])
            @include('superadmin.partials.kpi', ['label' => 'Attendance rate (30 days)', 'value' => $a['attendance_rate'], 'suffix' => '%'])
        </div>
        <div class="grid gap-6 lg:grid-cols-3">
            @include('superadmin.partials.bars', ['title' => 'Largest classes (students)', 'data' => $a['class_sizes'], 'color' => 'bg-navy'])
            @include('superadmin.partials.bars', ['title' => 'Attendance, last 30 days', 'data' => $a['attendance'], 'color' => 'bg-emerald-500', 'empty' => 'No attendance marked in the last 30 days.'])
            @include('superadmin.partials.bars', ['title' => 'Lesson plans by status', 'data' => $a['lessons_by_status'], 'color' => 'bg-flame'])
            @include('superadmin.partials.bars', ['title' => 'Resources by file type', 'data' => $a['resources_by_type'], 'color' => 'bg-navy-700'])
        </div>
    </div>

    {{-- ============ EXAMS & ADMISSIONS ============ --}}
    <div data-panel="exams" id="panel-exams" role="tabpanel" aria-labelledby="tab-exams" tabindex="0" class="hidden space-y-8">
        <div>
            <h3 class="group-title">Hybrid exam papers</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @include('superadmin.partials.kpi', ['label' => 'Papers', 'value' => $e['papers'], 'hint' => number_format($e['papers_open']) . ' open now'])
                @include('superadmin.partials.kpi', ['label' => 'Questions', 'value' => $e['paper_questions']])
                @include('superadmin.partials.kpi', ['label' => 'Attempts', 'value' => $e['attempts'], 'hint' => number_format($e['attempts_today']) . ' today'])
                @include('superadmin.partials.kpi', ['label' => 'Average total score', 'value' => $e['avg_total_score'], 'hint' => $e['avg_minutes'] ? 'Average time ' . $e['avg_minutes'] . ' min' : null])
                @include('superadmin.partials.kpi', ['label' => 'Theory answers awaiting grading', 'value' => $e['awaiting_grading'], 'warn' => true])
                @include('superadmin.partials.kpi', ['label' => 'Flagged answers', 'value' => $e['flagged_answers'], 'warn' => true])
            </div>
            <div class="mt-4 grid gap-6 lg:grid-cols-4">
                @include('superadmin.partials.bars', ['title' => 'Papers by status', 'data' => $e['papers_by_status'], 'color' => 'bg-crimson'])
                @include('superadmin.partials.bars', ['title' => 'Attempts by status', 'data' => $e['attempts_by_status'], 'color' => 'bg-navy-700'])
                @include('superadmin.partials.bars', ['title' => 'Question types', 'data' => $e['question_types'], 'color' => 'bg-flame'])
                @include('superadmin.partials.bars', ['title' => 'Proctoring events', 'data' => $e['audit_events'], 'color' => 'bg-crimson', 'empty' => 'No proctoring events logged.'])
            </div>
        </div>

        <div>
            <h3 class="group-title">Staff exams and CBT</h3>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @include('superadmin.partials.kpi', ['label' => 'Staff exams', 'value' => $e['exams'], 'hint' => number_format($e['exam_questions']) . ' questions'])
                @include('superadmin.partials.kpi', ['label' => 'Attempts', 'value' => $e['exam_attempts'], 'hint' => number_format($e['exam_completed']) . ' completed'])
                @include('superadmin.partials.kpi', ['label' => 'Average score', 'value' => $e['exam_avg_pct'], 'suffix' => '%'])
                @include('superadmin.partials.kpi', ['label' => 'CBT attempts', 'value' => $e['cbt_total'], 'hint' => $delta($t['cbt_7d'], $t['cbt_prev_7d'])])
            </div>
            <div class="mt-4 grid gap-6 lg:grid-cols-3">
                @include('superadmin.partials.bars', ['title' => 'Staff exams by status', 'data' => $e['exams_by_status'], 'color' => 'bg-crimson'])
            </div>
        </div>

        <div>
            <h3 class="group-title">Entrance exams and applications</h3>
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
    <div data-panel="results" id="panel-results" role="tabpanel" aria-labelledby="tab-results" tabindex="0" class="hidden space-y-8">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Result sheets', 'value' => $r['sheets']])
            @include('superadmin.partials.kpi', ['label' => 'Subject entries', 'value' => $r['entries'], 'hint' => 'Average total ' . ($r['avg_total'] ?? '–')])
            @include('superadmin.partials.kpi', ['label' => 'Mid-term results', 'value' => $r['midterm'], 'hint' => $r['midterm_avg'] !== null ? 'Average ' . $r['midterm_avg'] . '%' : null])
            @include('superadmin.partials.kpi', ['label' => 'Grade bands defined', 'value' => $r['grade_bands']])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="panel lg:col-span-2">
                <h3 class="panel-title">Grade distribution (all entries)</h3>
                @if (count($r['grades']))
                    <div class="relative mt-4 h-60"><canvas id="chart-grades" role="img" aria-label="Grade distribution"></canvas></div>
                @else
                    <p class="mt-4 text-sm text-slate-500">No graded entries yet.</p>
                @endif
            </section>
            @include('superadmin.partials.bars', ['title' => 'Entry source', 'data' => $r['sources'], 'color' => 'bg-navy'])
            @include('superadmin.partials.bars', ['title' => 'Strongest subjects (average total)', 'data' => $r['top_subjects'], 'color' => 'bg-emerald-500'])
            @include('superadmin.partials.bars', ['title' => 'Weakest subjects (average total)', 'data' => $r['low_subjects'], 'color' => 'bg-crimson'])
            @include('superadmin.partials.bars', ['title' => 'Mid-term grades', 'data' => $r['midterm_grades'], 'color' => 'bg-flame'])
        </div>

        <div>
            <h3 class="group-title">Result cards</h3>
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
    <div data-panel="content" id="panel-content" role="tabpanel" aria-labelledby="tab-content" tabindex="0" class="hidden space-y-6">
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
            @include('superadmin.partials.bars', ['title' => 'Videos by status', 'data' => $c['videos_status'], 'color' => 'bg-crimson'])
            @include('superadmin.partials.bars', ['title' => 'Messages by department', 'data' => $c['messages_dept'], 'color' => 'bg-navy-700'])

            <section class="panel">
                <h3 class="panel-title">Most watched videos</h3>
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
    <div data-panel="activity" id="panel-activity" role="tabpanel" aria-labelledby="tab-activity" tabindex="0" class="hidden space-y-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @include('superadmin.partials.kpi', ['label' => 'Events recorded', 'value' => $l['total']])
            @include('superadmin.partials.kpi', ['label' => 'Last 24 hours', 'value' => $l['last_24h']])
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="panel lg:col-span-2">
                <h3 class="panel-title">Events per day, last 14 days</h3>
                <div class="relative mt-4 h-60"><canvas id="chart-activity" role="img" aria-label="Audit events per day"></canvas></div>
            </section>
            @include('superadmin.partials.bars', ['title' => 'Events by type (30 days)', 'data' => $l['by_event'], 'color' => 'bg-navy'])
            @include('superadmin.partials.bars', ['title' => 'Most changed records', 'data' => $l['by_model'], 'color' => 'bg-crimson'])
        </div>

        <section class="overflow-hidden rounded-[14px] border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-4 border-b-2 border-crimson/80 px-6 py-4">
                <div class="flex items-center gap-3">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60 motion-reduce:animate-none"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    </span>
                    <h3 class="font-display text-lg font-semibold text-navy">Live system activity</h3>
                </div>
                <a href="{{ route('superadmin.audit') }}" class="rounded text-sm font-semibold text-crimson hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson">View all logs</a>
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
                                        <span class="flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold {{ $log->causer ? 'bg-navy text-white ring-2 ring-crimson/30' : 'bg-slate-200 text-slate-600' }}">{{ mb_strtoupper(mb_substr($actor, 0, 1)) }}</span>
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

    Chart.defaults.font.family = "'Figtree', ui-sans-serif, system-ui, sans-serif";
    Chart.defaults.color = '#64748b';

    const tint = (hex, a) => {
        const n = parseInt(hex.slice(1), 16);
        return `rgba(${n >> 16}, ${(n >> 8) & 255}, ${n & 255}, ${a})`;
    };

    function drawCharts(tab) {
        (charts[tab] || []).forEach((c) => {
            const el = document.getElementById(c.id);
            if (!el || made[c.id]) return;
            const ring = c.type === 'doughnut';
            const line = c.type === 'line';
            made[c.id] = new Chart(el, {
                type: c.type,
                data: {
                    labels: c.labels,
                    datasets: [{
                        label: c.label,
                        data: c.values,
                        backgroundColor: line ? tint(c.line, .1) : c.colors,
                        borderColor: line ? c.line : '#fff',
                        borderWidth: line ? 2.5 : (ring ? 2 : 0),
                        tension: 0.35,
                        fill: line,
                        spanGaps: true,
                        borderRadius: 5,
                        maxBarThickness: 36,
                        pointRadius: line ? 3 : 0,
                        pointHoverRadius: line ? 5 : 0,
                        pointBackgroundColor: line ? '#fff' : undefined,
                        pointBorderColor: line ? c.line : undefined,
                        pointBorderWidth: line ? 2 : 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: ring ? '62%' : undefined,
                    plugins: {
                        legend: { display: ring, position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } },
                        tooltip: { backgroundColor: '#041F36', padding: 10, cornerRadius: 8, titleFont: { weight: '600' } },
                    },
                    scales: ring ? {} : {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#EEF1F5' }, border: { display: false } },
                        x: { grid: { display: false }, border: { color: '#E3E8EF' }, ticks: { maxRotation: 0, autoSkip: true } },
                    },
                },
            });
        });
    }

    const tabButtons = [...document.querySelectorAll('[data-tab]')];
    const panels = [...document.querySelectorAll('[data-panel]')];

    function showTab(name, focus) {
        if (!panels.some((p) => p.dataset.panel === name)) name = 'overview';
        tabButtons.forEach((t) => {
            const on = t.dataset.tab === name;
            t.setAttribute('aria-selected', on);
            t.tabIndex = on ? 0 : -1;
            t.classList.toggle('is-active', on);
            if (on && focus) t.focus();
        });
        panels.forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== name));
        drawCharts(name);
        history.replaceState(null, '', '#' + name);
    }

    tabButtons.forEach((t, i) => {
        t.addEventListener('click', () => showTab(t.dataset.tab));
        // Arrow keys move between tabs
        t.addEventListener('keydown', (e) => {
            const keys = { ArrowRight: 1, ArrowLeft: -1 };
            if (e.key === 'Home') { e.preventDefault(); showTab(tabButtons[0].dataset.tab, true); }
            else if (e.key === 'End') { e.preventDefault(); showTab(tabButtons[tabButtons.length - 1].dataset.tab, true); }
            else if (keys[e.key]) {
                e.preventDefault();
                const next = (i + keys[e.key] + tabButtons.length) % tabButtons.length;
                showTab(tabButtons[next].dataset.tab, true);
            }
        });
    });
    showTab(location.hash.slice(1) || 'overview');
</script>
@endpush