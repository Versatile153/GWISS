@extends('superadmin.layouts.app')

@section('title', 'Manage Users')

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
    .ustat--alert .ustat-label{color:rgba(255,255,255,.82)}
    .ustat-num{margin:2px 0 0;font-family:'Fraunces',Georgia,serif;font-size:2.15rem;font-weight:600;
               line-height:1.15;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
    .ustat-hint{margin:2px 0 0;font-size:.8rem;color:#B9BEC6}
    .ustat--alert .ustat-hint{color:rgba(255,255,255,.8)}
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
    .share-row{display:block;padding:8px 8px;margin:0 -8px;border-radius:8px;transition:background-color .15s}
    .share-row:hover{background:#F4F6F9}
    .share-row:focus-visible{outline:2px solid #9B0E16;outline-offset:1px}
    .share-track{height:7px;border-radius:9999px;background:#EEF1F5;overflow:hidden}
    .share-fill{height:100%;border-radius:9999px;background:#06304F}
    .share-fill--warn{background:#F58A2E}
    .share-fill--crimson{background:#9B0E16}

    /* ---------- Table ---------- */
    .utable thead th{font-size:.75rem;font-weight:600;color:#64748b;white-space:nowrap}
    .utable tbody tr{transition:background-color .15s}
    .utable tbody tr.is-picked{background:#F1F6FB}

    /* ---------- Bulk bar ---------- */
    .bulkbar{position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:30;width:min(94vw,760px);
             display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:12px 16px;border-radius:14px;color:#fff;
             background:#06304F;border-top:3px solid #9B0E16;box-shadow:0 24px 48px -16px rgba(4,31,54,.6)}
    .bulkbar button,.bulkbar select{min-height:36px;border-radius:8px;font-size:.8rem;font-weight:600}
    .bulkbar .b-main{padding:0 14px;background:#fff;color:#06304F}
    .bulkbar .b-main:hover{background:#F1F4F8}
    .bulkbar .b-warn{padding:0 14px;background:#F58A2E;color:#2b1500}
    .bulkbar .b-warn:hover{background:#ffa04f}
    .bulkbar .b-ghost{padding:0 12px;color:#B9BEC6}
    .bulkbar .b-ghost:hover{color:#fff}
    .bulkbar select{padding:0 10px;color:#06304F;background:#fff}
    .bulkbar :focus-visible{outline:2px solid #F58A2E;outline-offset:2px}
</style>
@endpush

@php
    $selectableIds = $users->getCollection()->filter(fn ($u) => auth()->id() !== $u->id)->pluck('id')->values();
    $hasFilters    = $q !== '' || $roleId || $status || $activity || ($sort && $sort !== 'newest');
    $total         = max(1, $counts['total']);
    $share         = fn ($n) => (int) round($n / $total * 100);
    $fieldCls      = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm outline-none transition focus:border-navy focus:ring-4 focus:ring-navy/15';
@endphp

@section('content')
<div x-data="usersPage()" class="h-full space-y-6">

    {{-- Summary strip --}}
    <section class="ustrip" aria-label="Account summary">
        <div class="ustrip-grid">
            <div class="ustat">
                <p class="ustat-label">Total users</p>
                <p class="ustat-num">{{ number_format($counts['total']) }}</p>
                <p class="ustat-hint">{{ number_format($counts['new_30d']) }} joined in the last 30 days</p>
            </div>
            <div class="ustat">
                <p class="ustat-label">Active accounts</p>
                <p class="ustat-num">{{ number_format($counts['active']) }}</p>
                <p class="ustat-hint">{{ number_format($counts['active_7d']) }} signed in this week</p>
            </div>
            <div class="ustat">
                <p class="ustat-label">Admins</p>
                <p class="ustat-num">{{ number_format($counts['admins']) }}</p>
                <p class="ustat-hint">Full system access</p>
            </div>
            <div class="ustat {{ $counts['suspended'] > 0 ? 'ustat--alert' : '' }}">
                <p class="ustat-label">Suspended</p>
                <p class="ustat-num">{{ number_format($counts['suspended']) }}</p>
                <p class="ustat-hint">
                    @if ($counts['suspended'] > 0)
                        <a href="{{ route('superadmin.users.index', ['status' => 'suspended']) }}" class="font-semibold text-white underline decoration-white/40 underline-offset-4 hover:decoration-white">Show them</a>
                    @else
                        Nobody is blocked
                    @endif
                </p>
            </div>
        </div>
    </section>

    {{-- Analysis --}}
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="panel">
            <h3 class="panel-title">Who is on the system</h3>
            <div class="mt-3">
                @forelse ($roleMix as $row)
                    <a href="{{ route('superadmin.users.index', ['role' => $row['id']]) }}" class="share-row">
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="truncate text-slate-700">{{ $row['label'] }}</span>
                            <span class="shrink-0 tabular-nums text-slate-500">{{ number_format($row['count']) }} ({{ $share($row['count']) }}%)</span>
                        </div>
                        <div class="share-track mt-1.5"><div class="share-fill" style="width: {{ $share($row['count']) }}%"></div></div>
                    </a>
                @empty
                    <p class="py-4 text-sm text-slate-500">No roles have been set up yet.</p>
                @endforelse

                @if ($counts['no_role'] > 0)
                    <a href="{{ route('superadmin.users.index', ['activity' => 'norole']) }}" class="share-row">
                        <div class="flex items-baseline justify-between gap-3 text-sm">
                            <span class="text-crimson-700">No role assigned</span>
                            <span class="tabular-nums text-slate-500">{{ number_format($counts['no_role']) }} ({{ $share($counts['no_role']) }}%)</span>
                        </div>
                        <div class="share-track mt-1.5"><div class="share-fill share-fill--crimson" style="width: {{ $share($counts['no_role']) }}%"></div></div>
                    </a>
                @endif
            </div>
        </section>

        <section class="panel">
            <h3 class="panel-title">Sign-in health</h3>
            <div class="mt-3">
                <a href="{{ route('superadmin.users.index', ['activity' => 'active7']) }}" class="share-row">
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="text-slate-700">Signed in this week</span>
                        <span class="tabular-nums text-slate-500">{{ number_format($counts['active_7d']) }} ({{ $share($counts['active_7d']) }}%)</span>
                    </div>
                    <div class="share-track mt-1.5"><div class="share-fill" style="width: {{ $share($counts['active_7d']) }}%"></div></div>
                </a>
                <a href="{{ route('superadmin.users.index', ['activity' => 'dormant']) }}" class="share-row">
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="text-slate-700">Not signed in for 30 days</span>
                        <span class="tabular-nums text-slate-500">{{ number_format($counts['dormant']) }} ({{ $share($counts['dormant']) }}%)</span>
                    </div>
                    <div class="share-track mt-1.5"><div class="share-fill share-fill--warn" style="width: {{ $share($counts['dormant']) }}%"></div></div>
                </a>
                <a href="{{ route('superadmin.users.index', ['activity' => 'never']) }}" class="share-row">
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="text-slate-700">Never signed in</span>
                        <span class="tabular-nums text-slate-500">{{ number_format($counts['never']) }} ({{ $share($counts['never']) }}%)</span>
                    </div>
                    <div class="share-track mt-1.5"><div class="share-fill share-fill--crimson" style="width: {{ $share($counts['never']) }}%"></div></div>
                </a>
                <p class="mt-3 text-xs leading-relaxed text-slate-500">Select a row to filter the list below. Accounts that have never signed in often need a password reset.</p>
            </div>
        </section>

        <section class="panel">
            <h3 class="panel-title">Newest accounts</h3>
            <ul class="mt-2 divide-y divide-slate-100">
                @forelse ($recent as $r)
                    <li class="flex items-center gap-3 py-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy text-xs font-bold text-flame">{{ mb_strtoupper(mb_substr($r->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1 leading-tight">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $r->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $r->role?->label ?: $r->role?->name ?: 'No role' }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-slate-400">{{ $r->created_at->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="py-4 text-sm text-slate-500">No accounts yet.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- Filters --}}
    <div class="panel !p-4">
        <form method="GET" action="{{ route('superadmin.users.index') }}" class="grid gap-3 md:grid-cols-6">
            <div class="md:col-span-2">
                <label for="f-q" class="mb-1 block text-xs font-medium text-slate-500">Search</label>
                <input id="f-q" type="text" name="q" value="{{ $q }}" placeholder="Name, email or phone" class="{{ $fieldCls }}">
            </div>
            <div>
                <label for="f-role" class="mb-1 block text-xs font-medium text-slate-500">Role</label>
                <select id="f-role" name="role" class="{{ $fieldCls }}">
                    <option value="">All roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" @selected($roleId == $role->id)>{{ $role->label ?: $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="f-status" class="mb-1 block text-xs font-medium text-slate-500">Status</label>
                <select id="f-status" name="status" class="{{ $fieldCls }}">
                    <option value="">All</option>
                    @foreach(\App\Http\Controllers\SuperAdmin\UserController::STATUSES as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="f-activity" class="mb-1 block text-xs font-medium text-slate-500">Sign-in</label>
                <select id="f-activity" name="activity" class="{{ $fieldCls }}">
                    <option value="">Any</option>
                    @foreach(\App\Http\Controllers\SuperAdmin\UserController::ACTIVITIES as $key => $label)
                        <option value="{{ $key }}" @selected($activity === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="f-sort" class="mb-1 block text-xs font-medium text-slate-500">Sort by</label>
                <select id="f-sort" name="sort" class="{{ $fieldCls }}">
                    @foreach(\App\Http\Controllers\SuperAdmin\UserController::SORTS as $key => $label)
                        <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-6">
                <button type="submit" class="btn btn-navy">Apply filters</button>
                @if($hasFilters)
                    <a href="{{ route('superadmin.users.index') }}" class="btn btn-ghost">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Users table --}}
    <div class="overflow-hidden rounded-[14px] border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-crimson/80 px-6 py-5">
            <div>
                <h2 class="font-display text-lg font-semibold text-navy">System users</h2>
                <p class="mt-0.5 text-sm text-slate-500">Students, parents, staff and admins. {{ number_format($users->total()) }} {{ $hasFilters ? 'match your filters' : 'in total' }}.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (\Illuminate\Support\Facades\Route::has('superadmin.users.export'))
                    <a href="{{ route('superadmin.users.export', request()->query()) }}" class="btn btn-ghost !min-h-0 !px-3 !py-2 text-sm">Export CSV</a>
                @endif
                @if($adminRoleId)
                    <a href="{{ route('superadmin.users.create', ['role' => $adminRoleId]) }}" class="btn btn-ghost !min-h-0 !px-3 !py-2 text-sm">Add admin</a>
                @endif
                <a href="{{ route('superadmin.users.create') }}" class="btn btn-crimson !min-h-0 !px-4 !py-2 text-sm">Add user</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="utable w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50">
                        <th scope="col" class="w-10 px-4 py-3">
                            <input type="checkbox" class="h-4 w-4 cursor-pointer accent-[#06304F]" aria-label="Select all on this page"
                                   :checked="allOn" @change="toggleAll($event.target.checked)" @disabled($selectableIds->isEmpty())>
                        </th>
                        <th scope="col" class="px-4 py-3">User</th>
                        <th scope="col" class="px-4 py-3">Role</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3">Last sign-in</th>
                        <th scope="col" class="px-4 py-3">Joined</th>
                        <th scope="col" class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($users as $user)
                        @php
                            $isSelf      = auth()->id() === $user->id;
                            $isAdmin     = $user->role?->name === 'admin';
                            $isSuspended = $user->status === 'suspended';
                            $lastLogin   = $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at) : null;
                        @endphp
                        <tr class="hover:bg-slate-50" :class="{ 'is-picked': selected.includes({{ $user->id }}) }">
                            <td class="px-4 py-4">
                                @unless($isSelf)
                                    <input type="checkbox" class="h-4 w-4 cursor-pointer accent-[#06304F]" aria-label="Select {{ $user->name }}"
                                           :checked="selected.includes({{ $user->id }})" @change="toggle({{ $user->id }})">
                                @endunless
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="mr-3 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy font-bold text-flame ring-2 ring-crimson/30">
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-semibold text-slate-900">
                                            {{ $user->name }}
                                            @if($isSelf)<span class="text-xs font-normal text-slate-400">(you)</span>@endif
                                        </div>
                                        <div class="truncate text-xs text-slate-500">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Role: inline change (confirmed with SweetAlert) --}}
                            <td class="px-4 py-4">
                                @if($isSelf)
                                    <span class="rounded-full bg-crimson-50 px-2.5 py-1 text-xs font-bold text-crimson-700">{{ $user->role?->label ?: $user->role?->name ?: 'No role' }}</span>
                                @else
                                    <form method="POST" action="{{ route('superadmin.users.role', $user) }}" class="js-role-form" data-name="{{ $user->name }}">
                                        @csrf @method('PATCH')
                                        <select name="role_id" data-original="{{ $user->role_id }}" aria-label="Role for {{ $user->name }}"
                                                class="js-role-select cursor-pointer rounded-full border-0 py-1 pl-3 pr-8 text-xs font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson {{ $isAdmin ? 'bg-crimson-50 text-crimson-700' : 'bg-navy/5 text-navy-700' }}">
                                            @unless($user->role)<option value="" selected disabled>No role</option>@endunless
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->label ?: $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                @if($isSuspended)
                                    <span class="rounded-full bg-crimson-50 px-2.5 py-1 text-xs font-bold text-crimson-700">Suspended</span>
                                @else
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">Active</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-slate-500">
                                @if($lastLogin)
                                    <time datetime="{{ $lastLogin->toIso8601String() }}" title="{{ $lastLogin->format('d M Y, H:i') }}">{{ $lastLogin->diffForHumans() }}</time>
                                @else
                                    <span class="font-medium text-crimson-700">Never</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>

                            <td class="px-4 py-4">
                                @include('superadmin.users._actions', [
                                    'user'        => $user,
                                    'adminRoleId' => $adminRoleId,
                                    'align'       => 'end',
                                    'activityUrl' => route('superadmin.users.show', $user),
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">No users match these filters</p>
                                <p class="mt-1 text-sm text-slate-500">Try a different search, or clear the filters to see everyone.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- Bulk actions --}}
    <form x-ref="bulkForm" method="POST" action="{{ \Illuminate\Support\Facades\Route::has('superadmin.users.bulk') ? route('superadmin.users.bulk') : '#' }}" style="display:none">
        @csrf
        <input type="hidden" name="action">
        <input type="hidden" name="role_id">
        <div data-ids></div>
    </form>

    @if (\Illuminate\Support\Facades\Route::has('superadmin.users.bulk'))
        <div class="bulkbar" x-show="selected.length" x-cloak x-transition.opacity role="region" aria-label="Actions for selected users">
            <span class="mr-auto text-sm font-semibold"><span x-text="selected.length"></span> selected</span>

            <select x-model="bulkRole" aria-label="Role to assign">
                <option value="">Choose a role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}">{{ $role->label ?: $role->name }}</option>
                @endforeach
            </select>
            <button type="button" class="b-main" @click="bulk('role')">Set role</button>
            <button type="button" class="b-main" @click="bulk('activate')">Reactivate</button>
            <button type="button" class="b-warn" @click="bulk('suspend')">Suspend</button>
            <button type="button" class="b-ghost" @click="selected = []">Clear</button>
        </div>
    @endif

    {{-- Slide-over drawer for user activity --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-40 overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true" @keydown.escape.window="open = false">
        <div class="absolute inset-0 overflow-hidden">
            <div x-show="open" x-transition:enter="ease-in-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0 bg-navy-900/60 backdrop-blur-[2px]" @click="open = false"></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="open" x-transition:enter="transform transition ease-in-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in-out duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="pointer-events-auto w-screen max-w-md">
                    <div class="flex h-full flex-col overflow-y-auto bg-white shadow-xl">

                        <div class="border-b-4 border-crimson bg-gradient-to-br from-navy to-navy-900 px-6 py-6 text-white">
                            <div class="flex items-start justify-between">
                                <h2 class="font-display text-lg font-semibold" id="slide-over-title">Account activity</h2>
                                <button type="button" class="rounded-md p-1 text-silver hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-flame" @click="open = false">
                                    <span class="sr-only">Close panel</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="mt-6" x-show="!loading && userData">
                                <div class="flex items-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-2xl font-bold text-navy ring-4 ring-crimson" x-text="userData ? userData.name.charAt(0).toUpperCase() : ''"></div>
                                    <div class="ml-4 min-w-0">
                                        <h3 class="truncate text-xl font-bold text-white" x-text="userData ? userData.name : ''"></h3>
                                        <p class="truncate text-sm text-silver" x-text="userData ? userData.email : ''"></p>
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-3 gap-3 text-sm">
                                    <div class="rounded-lg bg-white/10 p-3">
                                        <span class="block text-xs text-silver">Role</span>
                                        <span class="font-medium" x-text="userData && userData.role ? (userData.role.label || userData.role.name) : 'None'"></span>
                                    </div>
                                    <div class="rounded-lg bg-white/10 p-3">
                                        <span class="block text-xs text-silver">Joined</span>
                                        <span class="font-medium" x-text="userData ? userData.created_at_formatted : ''"></span>
                                    </div>
                                    <div class="rounded-lg bg-white/10 p-3">
                                        <span class="block text-xs text-silver">Last sign-in</span>
                                        <span class="font-medium" x-text="userData && userData.last_login ? userData.last_login : '–'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-show="loading" class="flex flex-1 items-center justify-center">
                            <svg class="h-8 w-8 animate-spin text-crimson motion-reduce:animate-none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>

                        <div class="flex-1 px-6 py-6" x-show="!loading && userData">
                            <h3 class="mb-6 font-display text-base font-semibold text-navy">Recent activity</h3>
                            <div class="flow-root">
                                <ul role="list" class="-mb-8">
                                    <template x-for="(activity, index) in activities" :key="activity.id">
                                        <li>
                                            <div class="relative pb-8">
                                                <span x-show="index !== activities.length - 1" class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                                                <div class="relative flex space-x-3">
                                                    <div>
                                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-navy/10 text-navy ring-8 ring-white"
                                                              :class="{
                                                                  'bg-emerald-100 text-emerald-700': ['created','reactivated'].includes(activity.event),
                                                                  'bg-crimson-50 text-crimson': ['deleted','suspended'].includes(activity.event),
                                                                  'bg-flame/20 text-[#8A4A0B]': ['role_changed','password_reset','signed_out'].includes(activity.event)
                                                              }">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </span>
                                                    </div>
                                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                                        <div>
                                                            <p class="text-sm text-slate-500"><span class="font-medium text-slate-900" x-text="activity.description"></span></p>
                                                            <p class="mt-1 text-xs text-slate-400" x-text="activity.time_ago"></p>
                                                            <template x-if="activity.changes && Object.keys(activity.changes).length">
                                                                <div class="mt-2 rounded border border-slate-100 bg-slate-50 p-2 font-mono text-xs text-slate-600">
                                                                    <template x-for="(val, key) in activity.changes" :key="key">
                                                                        <div><span class="font-bold text-slate-900" x-text="key"></span>: <span class="text-navy-700" x-text="val"></span></div>
                                                                    </template>
                                                                </div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </template>
                                    <li x-show="activities.length === 0">
                                        <div class="py-4 text-center text-sm text-slate-500">No activity recorded for this user yet.</div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
function usersPage() {
    return {
        open: false,
        userData: null,
        activities: [],
        loading: false,
        selected: [],
        pageIds: @json($selectableIds),
        bulkRole: '',

        async fetchUser(url) {
            this.loading = true;
            this.open = true;
            try {
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                const data = await response.json();
                this.userData = data.user;
                this.activities = data.activities;
            } catch (error) {
                console.error('Error fetching user:', error);
            } finally {
                this.loading = false;
            }
        },

        get allOn() { return this.pageIds.length > 0 && this.selected.length === this.pageIds.length; },
        toggle(id) {
            const i = this.selected.indexOf(id);
            i > -1 ? this.selected.splice(i, 1) : this.selected.push(id);
        },
        toggleAll(on) { this.selected = on ? [...this.pageIds] : []; },

        bulk(action) {
            if (action === 'role' && !this.bulkRole) {
                Swal.fire({ icon: 'info', title: 'Choose a role first', confirmButtonColor: '#06304F' });
                return;
            }
            const n = this.selected.length;
            const verb = { suspend: 'Suspend', activate: 'Reactivate', role: 'Change the role of' }[action];
            const noun = n === 1 ? 'account' : 'accounts';

            Swal.fire({
                icon: action === 'suspend' ? 'warning' : 'question',
                title: `${verb} ${n} ${noun}?`,
                text: 'Your own account and super admin accounts are skipped automatically.',
                showCancelButton: true,
                confirmButtonText: 'Yes, continue',
                confirmButtonColor: action === 'suspend' ? '#F58A2E' : '#06304F',
                reverseButtons: true,
            }).then((r) => {
                if (!r.isConfirmed) return;
                const f = this.$refs.bulkForm;
                f.querySelector('[name=action]').value = action;
                f.querySelector('[name=role_id]').value = this.bulkRole;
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

/* Inline role dropdown (confirmed with SweetAlert; Swal is loaded by the actions partial) */
document.addEventListener('DOMContentLoaded', () => {
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    document.querySelectorAll('select.js-role-select').forEach((select) => {
        select.addEventListener('change', () => {
            const form = select.closest('form');
            const label = select.options[select.selectedIndex].text.trim();

            Swal.fire({
                icon: 'question',
                title: 'Change role?',
                html: `Set <b>${esc(form.dataset.name)}</b> as <b>${esc(label)}</b>?`,
                showCancelButton: true,
                confirmButtonText: 'Yes, change role',
                confirmButtonColor: '#06304F',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    select.value = select.dataset.original; // revert
                }
            });
        });
    });
});
</script>
@endpush