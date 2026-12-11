@extends('superadmin.layouts.app')

@php
    $isEdit  = isset($user) && $user;
    $isSelf  = $isEdit && auth()->id() === $user->id;
    $preRole = $preRole ?? null;

    $inputClass = 'w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm outline-none transition placeholder:text-slate-400 focus:border-navy focus:ring-4 focus:ring-navy/15';
    $labelClass = 'mb-1 block text-xs font-medium text-slate-500';

    $lastLogin   = $isEdit && $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at) : null;
    $adminRoleId = $roles->firstWhere('name', 'admin')?->id;
@endphp

@section('title', $isEdit ? 'Edit User' : 'Add User')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">

    <div>
        <a href="{{ route('superadmin.users.index') }}" class="rounded text-sm font-medium text-slate-500 hover:text-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson">&larr; Back to users</a>
    </div>

    {{-- Who you are editing --}}
    @if($isEdit)
        <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-navy to-navy-900 text-white shadow-lg shadow-navy/20">
            <div class="flex flex-wrap items-center gap-4 p-6">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-white text-xl font-bold text-navy ring-4 ring-crimson">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="truncate font-display text-xl font-semibold">{{ $user->name }}@if($isSelf) <span class="text-sm font-normal text-silver">(you)</span>@endif</h2>
                    <p class="truncate text-sm text-silver">{{ $user->email }}</p>
                </div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="rounded-full bg-white/10 px-3 py-1">{{ $user->role?->label ?: $user->role?->name ?: 'No role' }}</span>
                    <span class="rounded-full px-3 py-1 {{ $user->status === 'suspended' ? 'bg-crimson text-white' : 'bg-emerald-500/20 text-emerald-200' }}">{{ ucfirst($user->status ?? 'active') }}</span>
                </div>
            </div>
            <dl class="grid grid-cols-2 border-t border-white/10 text-sm">
                <div class="px-6 py-3">
                    <dt class="text-xs text-silver">Joined</dt>
                    <dd class="font-medium">{{ $user->created_at->format('M d, Y') }}</dd>
                </div>
                <div class="border-l border-white/10 px-6 py-3">
                    <dt class="text-xs text-silver">Last sign-in</dt>
                    <dd class="font-medium">{{ $lastLogin ? $lastLogin->diffForHumans() : 'Never' }}</dd>
                </div>
            </dl>
            <div class="h-1 bg-crimson"></div>
        </section>
    @endif

    <div class="overflow-hidden rounded-[14px] border border-slate-200 bg-white shadow-sm">
        <div class="border-b-2 border-crimson/80 px-6 py-5">
            <h2 class="font-display text-lg font-semibold text-navy">{{ $isEdit ? 'Account details' : 'Add a new user' }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                {{ $isEdit ? 'Update the name, contact details, role and status.' : 'Create an account and assign a role. Leave the password blank to generate one.' }}
            </p>
        </div>

        @if($errors->any())
            <div role="alert" class="mx-6 mt-6 rounded-lg border border-crimson/25 bg-crimson-50 px-4 py-3 text-sm text-crimson-700">
                <p class="font-semibold">Please fix the following</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('superadmin.users.update', $user) : route('superadmin.users.store') }}"
              class="space-y-5 p-6">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div>
                <label for="name" class="{{ $labelClass }}">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="{{ $inputClass }}">
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="email" class="{{ $labelClass }}">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="phone" class="{{ $labelClass }}">Phone (optional)</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="{{ $inputClass }}">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="role_id" class="{{ $labelClass }}">Role</label>
                    <select id="role_id" name="role_id" required @disabled($isSelf) class="{{ $inputClass }} {{ $isSelf ? 'opacity-60' : '' }}">
                        <option value="">Select a role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id ?? $preRole ?? '') === (string) $role->id)>
                                {{ $role->label ?: $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($isSelf)
                        <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                        <p class="mt-1 text-xs text-slate-400">You can't change your own role.</p>
                    @endif
                </div>
                <div>
                    <label for="status" class="{{ $labelClass }}">Status</label>
                    <select id="status" name="status" required @disabled($isSelf) class="{{ $inputClass }} {{ $isSelf ? 'opacity-60' : '' }}">
                        @foreach(\App\Http\Controllers\SuperAdmin\UserController::STATUSES as $s)
                            <option value="{{ $s }}" @selected(old('status', $user->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @if($isSelf)
                        <input type="hidden" name="status" value="{{ $user->status }}">
                        <p class="mt-1 text-xs text-slate-400">You can't change your own status.</p>
                    @endif
                </div>
            </div>

            @unless($isEdit)
                <div class="border-t border-slate-100 pt-5">
                    <p class="mb-3 text-xs text-slate-500">Password (optional). Leave both blank and a random one will be generated and shown once after saving.</p>
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="password" class="{{ $labelClass }}">Password</label>
                            <input id="password" type="password" name="password" autocomplete="new-password" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label for="password_confirmation" class="{{ $labelClass }}">Confirm password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>
            @endunless

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('superadmin.users.index') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-navy">{{ $isEdit ? 'Save changes' : 'Create account' }}</button>
            </div>
        </form>
    </div>

    {{-- Account actions: everything you can do to this account, in one place --}}
    @if($isEdit && !$isSelf)
        <section class="rounded-[14px] border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-sm font-bold text-navy">Account actions</h3>
            <p class="mb-4 mt-1 text-sm text-slate-500">Each action asks you to confirm first and is recorded in the audit trail.</p>
            @include('superadmin.users._actions', ['user' => $user, 'adminRoleId' => $adminRoleId, 'size' => 'md'])
        </section>
    @endif
</div>
@endsection