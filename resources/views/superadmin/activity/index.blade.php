@extends('superadmin.layouts.app')

@section('title', 'Account Activity')

@section('content')
<div class="space-y-6">

    <!-- Tabs for account types -->
    <div class="border-b border-slate-200">
        <nav class="-mb-px flex flex-wrap gap-x-6 gap-y-1" aria-label="Account types">
            @foreach ($types as $key => $label)
                <a href="{{ route('superadmin.activity.index', ['type' => $key, 'q' => $q]) }}"
                   class="whitespace-nowrap border-b-2 px-1 py-3 text-sm font-semibold transition-colors
                          {{ $type === $key
                              ? 'border-brand-500 text-brand-600'
                              : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700' }}">
                    {{ $label }}
                    <span class="ml-1.5 rounded-full px-2 py-0.5 text-xs
                                 {{ $type === $key ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ number_format($tabCounts[$key] ?? 0) }}
                    </span>
                </a>
            @endforeach
        </nav>
    </div>

    <!-- Search -->
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('superadmin.activity.index') }}" class="flex flex-wrap items-end gap-3">
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="flex-1 min-w-[200px]">
                <label for="q" class="block text-xs font-semibold text-slate-500">Search accounts</label>
                <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Name or email..."
                       class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30">
            </div>
            <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Search</button>
            @if($q)
                <a href="{{ route('superadmin.activity.index', ['type' => $type]) }}"
                   class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Clear</a>
            @endif
        </form>
    </div>

    <!-- Account list -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Accounts &mdash; Activity Overview</h2>
                <p class="mt-1 text-sm text-slate-500">Open an account's timeline, or manage the account directly from its row.</p>
            </div>

            {{-- Export everything + prune old logs (all accounts) --}}
            @include('superadmin.activity._log-tools', ['showPrune' => true, 'showExportAll' => true])
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-6 py-3">Account</th>
                        <th scope="col" class="px-6 py-3">Role</th>
                        <th scope="col" class="px-6 py-3">Total events</th>
                        <th scope="col" class="px-6 py-3">Last 30 days</th>
                        <th scope="col" class="px-6 py-3">Last activity</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($people as $p)
                        @php
                            $total  = $totals[$p->id]->total ?? 0;
                            $last   = $totals[$p->id]->last_at ?? null;
                            $last30 = $recent[$p->id] ?? 0;
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                                        {{ mb_strtoupper(mb_substr($p->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">{{ $p->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $p->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5">
                                @if($isSuper)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">Super Admin</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                        {{ $p->role?->label ?: ucfirst($p->role?->name ?? 'No role') }}
                                    </span>
                                    @if(($p->status ?? null) === 'suspended')
                                        <span class="ml-1 rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Suspended</span>
                                    @endif
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-slate-700 font-medium">{{ number_format($total) }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ number_format($last30) }}</td>
                            <td class="whitespace-nowrap px-6 py-3.5 text-slate-600">
                                {{ $last ? \Carbon\Carbon::parse($last)->diffForHumans() : '—' }}
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex flex-col items-end gap-2">
                                    @if($isSuper)
                                        <a href="{{ route('superadmin.activity.super-admins.show', $p) }}"
                                           class="text-sm font-semibold text-sky-700 hover:underline">View timeline &rarr;</a>
                                    @else
                                        <a href="{{ route('superadmin.activity.users.show', $p) }}"
                                           class="text-sm font-semibold text-sky-700 hover:underline">View timeline &rarr;</a>

                                        @if($canManage)
                                            @include('superadmin.users._actions', [
                                                'user'        => $p,
                                                'adminRoleId' => $adminRoleId,
                                                'size'        => 'sm',
                                            ])
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <p class="font-semibold text-slate-700">No accounts found</p>
                                <p class="mt-1 text-slate-500">Try changing the search or filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($people->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">{{ $people->links() }}</div>
        @endif
    </section>
</div>
@endsection