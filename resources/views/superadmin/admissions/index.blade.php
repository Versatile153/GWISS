@extends('superadmin.layouts.app')

@section('title', 'Admissions')

@push('styles')
<style>
    [x-cloak]{display:none !important}

    /* ---------- Summary strip (the crest banner, compact) ---------- */
    .ustrip{position:relative;overflow:hidden;border-radius:16px;color:#fff;
            background:linear-gradient(160deg,#08385C 0%,#06304F 48%,#041F36 100%);
            box-shadow:0 18px 38px -26px rgba(4,31,54,.75)}
    .ustrip::after{content:'';position:absolute;left:0;right:0;bottom:0;height:4px;background:#9B0E16;
                   box-shadow:0 -1px 0 rgba(185,190,198,.4)}
    .ustrip-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));padding-bottom:4px}
    .ustat{padding:18px 24px 22px}
    .ustat + .ustat{border-left:1px solid rgba(255,255,255,.1)}
    .ustat--alert{background:rgba(155,14,22,.9)}
    .ustat-label{margin:0;font-size:.85rem;font-weight:500;color:#B9BEC6}
    .ustat--alert .ustat-label,.ustat--alert .ustat-hint{color:rgba(255,255,255,.82)}
    .ustat-num{margin:2px 0 0;font-family:'Fraunces',Georgia,serif;font-size:2.15rem;font-weight:600;
               line-height:1.15;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
    .ustat-hint{margin:2px 0 0;font-size:.8rem;color:#B9BEC6}
    @media (max-width:767px){
        .ustrip-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .ustat{padding:14px 18px 16px}
        .ustat:nth-child(odd){border-left:0}
        .ustat:nth-child(n+3){border-top:1px solid rgba(255,255,255,.1)}
    }

    /* ---------- Panels ---------- */
    .panel{background:#fff;border:1px solid #E3E8EF;border-radius:14px;padding:20px;
           box-shadow:0 1px 2px rgba(6,48,79,.04),0 6px 20px -14px rgba(6,48,79,.14)}
    .panel-title{font-size:.9rem;font-weight:700;color:#06304F;margin:0}
    .share-row{display:block;padding:8px;margin:0 -8px;border-radius:8px;transition:background-color .15s}
    .share-row:hover{background:#F4F6F9}
    .share-row:focus-visible{outline:2px solid #9B0E16;outline-offset:1px}
    .share-track{height:7px;border-radius:9999px;background:#EEF1F5;overflow:hidden}
    .share-fill{height:100%;border-radius:9999px;background:#06304F}
    .share-fill--flame{background:#F58A2E}
    .share-fill--ok{background:#10b981}
    .share-fill--crimson{background:#9B0E16}

    /* ---------- Submissions mini chart ---------- */
    .spark{display:flex;align-items:flex-end;gap:5px;height:120px}
    .spark-col{flex:1;display:flex;flex-direction:column;justify-content:flex-end;height:100%}
    .spark-bar{border-radius:4px 4px 0 0;background:#06304F;min-height:3px}
    .spark-col.is-peak .spark-bar{background:#9B0E16}
    .spark-axis{display:flex;justify-content:space-between;margin-top:8px;font-size:.7rem;color:#94a3b8}

    /* ---------- Table ---------- */
    .utable thead th{font-size:.75rem;font-weight:600;color:#64748b;white-space:nowrap}
    .utable tbody tr{transition:background-color .15s}
    .utable tbody tr.is-picked{background:#F1F6FB}

    /* ---------- Bulk bar ---------- */
    .bulkbar{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:30;width:min(94vw,560px);
             display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:12px 16px;border-radius:14px;color:#fff;
             background:#06304F;border-top:3px solid #9B0E16;box-shadow:0 24px 48px -16px rgba(4,31,54,.6)}
    .bulkbar button{min-height:36px;border-radius:8px;font-size:.8rem;font-weight:600}
    .bulkbar .b-main{padding:0 14px;background:#fff;color:#06304F}
    .bulkbar .b-main:hover{background:#F1F4F8}
    .bulkbar .b-no{padding:0 14px;background:#9B0E16;color:#fff}
    .bulkbar .b-no:hover{background:#B3121B}
    .bulkbar .b-ghost{padding:0 12px;color:#B9BEC6}
    .bulkbar .b-ghost:hover{color:#fff}
    .bulkbar :focus-visible{outline:2px solid #F58A2E;outline-offset:2px}
</style>
@endpush

@php
    $pendingKey = \App\Http\Controllers\SuperAdmin\AdmissionController::PENDING;
    $okKey      = \App\Http\Controllers\SuperAdmin\AdmissionController::APPROVED;
    $noKey      = \App\Http\Controllers\SuperAdmin\AdmissionController::DECLINED;

    $canAct    = \Illuminate\Support\Facades\Route::has('superadmin.admissions.decide');
    $canBulk   = \Illuminate\Support\Facades\Route::has('superadmin.admissions.bulk');
    $canExport = \Illuminate\Support\Facades\Route::has('superadmin.admissions.export');
    $canView   = \Illuminate\Support\Facades\Route::has('superadmin.admissions.show');

    $selectableIds = $applications->getCollection()->where('status', $pendingKey)->pluck('id')->values();
    $hasFilters    = $q !== '' || $status || $from || $to || ($sort && $sort !== 'newest');
    $total         = max(1, $counts['total']);
    $share         = fn ($n) => (int) round($n / $total * 100);
    $fieldCls      = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15';

    $pillFor = fn ($s) => match ($s) {
        $pendingKey => 'bg-flame/15 text-[#8A4A0B]',
        $okKey      => 'bg-emerald-50 text-emerald-700',
        $noKey      => 'bg-crimson-50 text-crimson-700',
        default     => 'bg-navy/5 text-navy-700',
    };
    $barFor = fn ($s) => match ($s) {
        $pendingKey => 'share-fill--flame',
        $okKey      => 'share-fill--ok',
        $noKey      => 'share-fill--crimson',
        default     => '',
    };

    $peak     = max($trend['values']) ?: 0;
    $newDelta = $counts['prev_30d'] > 0
        ? (($counts['new_30d'] >= $counts['prev_30d'] ? '+' : '-') . abs((int) round(($counts['new_30d'] - $counts['prev_30d']) / $counts['prev_30d'] * 100)) . '% on the 30 days before')
        : null;

    $btn = 'rounded-md px-2.5 py-1 text-xs font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson';
@endphp

@section('content')
<div x-data="admissionsPage()" class="space-y-6">

    {{-- Summary strip --}}
    <section class="ustrip" aria-label="Admissions summary">
        <div class="ustrip-grid">
            <div class="ustat">
                <p class="ustat-label">Applications</p>
                <p class="ustat-num">{{ number_format($counts['total']) }}</p>
                <p class="ustat-hint">{{ number_format($counts['new_7d']) }} received this week</p>
            </div>
            <div class="ustat {{ $counts['pending'] > 0 ? 'ustat--alert' : '' }}">
                <p class="ustat-label">Awaiting decision</p>
                <p class="ustat-num">{{ number_format($counts['pending']) }}</p>
                <p class="ustat-hint">
                    @if ($counts['pending'] > 0)
                        <a href="{{ route('superadmin.admissions.index', ['status' => $pendingKey, 'sort' => 'oldest']) }}" class="font-semibold text-white underline decoration-white/40 underline-offset-4 hover:decoration-white">Oldest first</a>
                        @if ($counts['oldest_days'] !== null) &middot; longest wait {{ $counts['oldest_days'] }} {{ \Illuminate\Support\Str::plural('day', $counts['oldest_days']) }}@endif
                    @else
                        Nothing waiting
                    @endif
                </p>
            </div>
            <div class="ustat">
                <p class="ustat-label">Approved</p>
                <p class="ustat-num">{{ number_format($counts['approved']) }}</p>
                <p class="ustat-hint">{{ $counts['approval_rate'] !== null ? $counts['approval_rate'] . '% of decided applications' : 'No decisions yet' }}</p>
            </div>
            <div class="ustat">
                <p class="ustat-label">Declined</p>
                <p class="ustat-num">{{ number_format($counts['declined']) }}</p>
                <p class="ustat-hint">{{ number_format($counts['new_30d']) }} received in 30 days</p>
            </div>
        </div>
    </section>

    {{-- Analysis --}}
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="panel">
            <h3 class="panel-title">Where applications stand</h3>
            <div class="mt-3">
                @forelse ($byStatus as $key => $count)
                    <a href="{{ route('superadmin.admissions.index', ['status' => $key]) }}" class="share-row">
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="text-slate-700">{{ \Illuminate\Support\Str::headline((string) $key) }}</span>
                            <span class="shrink-0 tabular-nums text-slate-500">{{ number_format($count) }} ({{ $share($count) }}%)</span>
                        </div>
                        <div class="share-track mt-1.5"><div class="share-fill {{ $barFor($key) }}" style="width: {{ $share($count) }}%"></div></div>
                    </a>
                @empty
                    <p class="py-4 text-sm text-slate-500">No applications yet.</p>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <h3 class="panel-title">Received, last 14 days</h3>
            <div class="spark mt-4" role="img" aria-label="Applications received per day over the last 14 days">
                @foreach ($trend['values'] as $i => $v)
                    <div class="spark-col {{ $v === $peak && $peak > 0 ? 'is-peak' : '' }}" title="{{ $trend['labels'][$i] }}: {{ $v }}">
                        <div class="spark-bar" style="height: {{ $peak > 0 ? max(3, (int) round($v / $peak * 100)) : 3 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="spark-axis"><span>{{ $trend['labels'][0] }}</span><span>{{ end($trend['labels']) }}</span></div>
            <p class="mt-3 text-xs text-slate-500">
                {{ number_format($counts['new_30d']) }} in the last 30 days{{ $newDelta ? ', ' . $newDelta : '' }}.
            </p>
        </section>

        <section class="panel">
            <h3 class="panel-title">Waiting longest</h3>
            <ul class="mt-2 divide-y divide-slate-100">
                @forelse ($oldest as $o)
                    @php $days = (int) $o->created_at->diffInDays(now()); @endphp
                    <li class="flex items-center gap-3 py-2.5">
                        <div class="min-w-0 flex-1 leading-tight">
                            @if ($canView)
                                <a href="{{ route('superadmin.admissions.show', $o) }}"
                                   class="truncate text-sm font-semibold text-slate-800 hover:text-navy hover:underline underline-offset-2">
                                    {{ $o->student_full_name }}
                                </a>
                            @else
                                <p class="truncate text-sm font-semibold text-slate-800">{{ $o->student_full_name }}</p>
                            @endif
                            <p class="truncate text-xs text-slate-500">{{ $o->reference }} &middot; {{ $o->class_label }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold tabular-nums {{ $days >= 7 ? 'bg-crimson text-white' : 'bg-slate-100 text-slate-600' }}">{{ $days }}d</span>
                    </li>
                @empty
                    <li class="py-4 text-sm text-slate-500">No applications are waiting for a decision.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- Filters --}}
    <div class="panel !p-4">
        <form method="GET" action="{{ route('superadmin.admissions.index') }}" class="grid gap-3 md:grid-cols-6">
            <div class="md:col-span-2">
                <label for="f-q" class="mb-1 block text-xs font-medium text-slate-500">Search</label>
                <input id="f-q" type="text" name="q" value="{{ $q }}" placeholder="Reference, applicant or parent email" class="{{ $fieldCls }}">
            </div>
            <div>
                <label for="f-status" class="mb-1 block text-xs font-medium text-slate-500">Status</label>
                <select id="f-status" name="status" class="{{ $fieldCls }}">
                    <option value="">All</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ \Illuminate\Support\Str::headline((string) $s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="f-from" class="mb-1 block text-xs font-medium text-slate-500">From</label>
                <input id="f-from" type="date" name="from" value="{{ $from }}" class="{{ $fieldCls }}">
            </div>
            <div>
                <label for="f-to" class="mb-1 block text-xs font-medium text-slate-500">To</label>
                <input id="f-to" type="date" name="to" value="{{ $to }}" class="{{ $fieldCls }}">
            </div>
            <div>
                <label for="f-sort" class="mb-1 block text-xs font-medium text-slate-500">Sort by</label>
                <select id="f-sort" name="sort" class="{{ $fieldCls }}">
                    @foreach(\App\Http\Controllers\SuperAdmin\AdmissionController::SORTS as $key => $label)
                        <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-6">
                <button type="submit" class="btn btn-navy">Apply filters</button>
                @if($hasFilters)
                    <a href="{{ route('superadmin.admissions.index') }}" class="btn btn-ghost">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Applications table --}}
    <div class="overflow-hidden rounded-[14px] border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-crimson/80 px-6 py-5">
            <div>
                <h2 class="font-display text-lg font-semibold text-navy">Admission applications</h2>
                <p class="mt-0.5 text-sm text-slate-500">Review and decide. {{ number_format($applications->total()) }} {{ $hasFilters ? 'match your filters' : 'in total' }}.</p>
            </div>
            @if ($canExport)
                <a href="{{ route('superadmin.admissions.export', request()->query()) }}" class="btn btn-ghost !min-h-0 !px-3 !py-2 text-sm">Export CSV</a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="utable w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50">
                        @if ($canBulk)
                            <th scope="col" class="w-10 px-4 py-3">
                                <input type="checkbox" class="h-4 w-4 cursor-pointer accent-[#06304F]" aria-label="Select all pending on this page"
                                       :checked="allOn" @change="toggleAll($event.target.checked)" @disabled($selectableIds->isEmpty())>
                            </th>
                        @endif
                        <th scope="col" class="px-4 py-3">Reference</th>
                        <th scope="col" class="px-4 py-3">Applicant</th>
                        <th scope="col" class="px-4 py-3">Class</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Received</th>
                        <th scope="col" class="px-4 py-3 text-right">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($applications as $app)
                        @php
                            $isPending = $app->status === $pendingKey;
                            $isDecided = in_array($app->status, [$okKey, $noKey], true);
                            $waiting   = (int) $app->created_at->diffInDays(now());
                        @endphp
                        <tr class="hover:bg-slate-50" :class="{ 'is-picked': selected.includes({{ $app->id }}) }">
                            @if ($canBulk)
                                <td class="px-4 py-4">
                                    @if($isPending)
                                        <input type="checkbox" class="h-4 w-4 cursor-pointer accent-[#06304F]" aria-label="Select {{ $app->reference }}"
                                               :checked="selected.includes({{ $app->id }})" @change="toggle({{ $app->id }})">
                                    @endif
                                </td>
                            @endif

                            <td class="px-4 py-4 font-mono text-xs text-slate-600">{{ $app->reference }}</td>

                            <td class="px-4 py-4">
                                @if ($canView)
                                    <a href="{{ route('superadmin.admissions.show', $app) }}"
                                       class="font-semibold text-slate-900 hover:text-navy hover:underline underline-offset-2">
                                        {{ $app->student_full_name }}
                                    </a>
                                @else
                                    <div class="font-semibold text-slate-900">{{ $app->student_full_name }}</div>
                                @endif
                                <div class="text-xs text-slate-500">{{ $app->parent_email }}</div>
                            </td>

                            <td class="px-4 py-4 text-slate-600">{{ $app->class_label }}</td>

                            <td class="px-4 py-4">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $pillFor($app->status) }}">{{ $app->status_label }}</span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-slate-500">
                                {{ $app->created_at->format('M d, Y') }}
                                @if($isPending && $waiting >= 1)
                                    <span class="block text-xs {{ $waiting >= 7 ? 'font-semibold text-crimson-700' : 'text-slate-400' }}">Waiting {{ $waiting }} {{ \Illuminate\Support\Str::plural('day', $waiting) }}</span>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    @if ($canView)
                                        <a href="{{ route('superadmin.admissions.show', $app) }}"
                                           class="{{ $btn }} border border-slate-200 bg-white text-navy hover:border-navy hover:bg-slate-50">
                                            <i class="fas fa-eye me-1"></i> View
                                        </a>
                                    @endif

                                    @if ($canAct)
                                        @if($isPending)
                                            <form method="POST" action="{{ route('superadmin.admissions.decide', $app) }}" class="js-confirm"
                                                  data-icon="question"
                                                  data-title="Approve {{ $app->student_full_name }}?"
                                                  data-text="Application {{ $app->reference }} will be marked as approved."
                                                  data-confirm="Yes, approve" data-color="#06304F">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="approve">
                                                <button class="{{ $btn }} bg-navy text-white hover:bg-navy-700">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('superadmin.admissions.decide', $app) }}" class="js-confirm"
                                                  data-icon="warning"
                                                  data-title="Decline {{ $app->student_full_name }}?"
                                                  data-text="Application {{ $app->reference }} will be marked as declined. You can reopen it later."
                                                  data-confirm="Yes, decline" data-color="#9B0E16">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="decline">
                                                <button class="{{ $btn }} border border-[#e2c4c6] bg-white text-crimson hover:border-crimson hover:bg-crimson-50">Decline</button>
                                            </form>
                                        @elseif($isDecided)
                                            <form method="POST" action="{{ route('superadmin.admissions.decide', $app) }}" class="js-confirm"
                                                  data-icon="question"
                                                  data-title="Reopen {{ $app->reference }}?"
                                                  data-text="It goes back to awaiting a decision."
                                                  data-confirm="Yes, reopen" data-color="#06304F">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="decision" value="reopen">
                                                <button class="{{ $btn }} border border-slate-200 text-slate-700 hover:border-navy hover:bg-slate-50">Reopen</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">No applications found</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $hasFilters ? 'Try different filters, or clear them to see everything.' : 'New applications will appear here as they are submitted.' }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">{{ $applications->links() }}</div>
        @endif
    </div>

    {{-- Bulk decisions --}}
    @if ($canBulk)
        <form x-ref="bulkForm" method="POST" action="{{ route('superadmin.admissions.bulk') }}" style="display:none">
            @csrf
            <input type="hidden" name="decision">
            <div data-ids></div>
        </form>

        <div class="bulkbar" x-show="selected.length" x-cloak x-transition.opacity role="region" aria-label="Decisions for selected applications">
            <span class="mr-auto text-sm font-semibold"><span x-text="selected.length"></span> selected</span>
            <button type="button" class="b-main" @click="bulk('approve')">Approve</button>
            <button type="button" class="b-no" @click="bulk('decline')">Decline</button>
            <button type="button" class="b-ghost" @click="selected = []">Clear</button>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function admissionsPage() {
    return {
        selected: [],
        pageIds: @json($selectableIds),

        get allOn() { return this.pageIds.length > 0 && this.selected.length === this.pageIds.length; },
        toggle(id) {
            const i = this.selected.indexOf(id);
            i > -1 ? this.selected.splice(i, 1) : this.selected.push(id);
        },
        toggleAll(on) { this.selected = on ? [...this.pageIds] : []; },

        bulk(decision) {
            const n = this.selected.length;
            const verb = decision === 'approve' ? 'Approve' : 'Decline';
            const noun = n === 1 ? 'application' : 'applications';

            Swal.fire({
                icon: decision === 'approve' ? 'question' : 'warning',
                title: `${verb} ${n} ${noun}?`,
                text: 'Applications that have already been decided are skipped automatically.',
                showCancelButton: true,
                confirmButtonText: `Yes, ${verb.toLowerCase()}`,
                confirmButtonColor: decision === 'approve' ? '#06304F' : '#9B0E16',
                reverseButtons: true,
            }).then((r) => {
                if (!r.isConfirmed) return;
                const f = this.$refs.bulkForm;
                f.querySelector('[name=decision]').value = decision;
                const box = f.querySelector('[data-ids]');
                box.innerHTML = '';
                this.selected.forEach((id) => {
                    const input = document.createElement('input');
                    input.type = 'hidden'; input.name = 'ids[]'; input.value = id;
                    box.appendChild(input);
                });
                f.submit();
            });
        },
    };
}

document.addEventListener('DOMContentLoaded', () => {
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });

    /* Flash messages */
    @if(session('success'))
        Toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Something went wrong', text: @json(session('error')), confirmButtonColor: '#06304F' });
    @endif

    /* Confirm-then-submit for single decisions */
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('form.js-confirm');
        if (!form || form.dataset.confirmed === '1') return;
        e.preventDefault();
        Swal.fire({
            icon: form.dataset.icon || 'question',
            title: form.dataset.title,
            text: form.dataset.text,
            showCancelButton: true,
            confirmButtonText: form.dataset.confirm || 'Yes',
            confirmButtonColor: form.dataset.color || '#06304F',
            reverseButtons: true,
        }).then((r) => { if (r.isConfirmed) { form.dataset.confirmed = '1'; form.submit(); } });
    });
});
</script>
@endpush