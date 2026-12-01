@extends('superadmin.layouts.app')

@php
    $isEdit = isset($user) && $user;
    $isSelf = $isEdit && auth()->id() === $user->id;
    $preRole = $preRole ?? null;
    $inputClass = 'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 outline-none text-sm transition bg-white';
@endphp

@section('title', $isEdit ? 'Edit User' : 'Add User')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="mb-4">
        <a href="{{ route('superadmin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to users</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-800">{{ $isEdit ? 'Edit ' . $user->name : 'Add a new user' }}</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $isEdit ? 'Update account details, role and status.' : 'Create an account and assign a role. Leave the password blank to generate one.' }}
            </p>
        </div>

        @if($errors->any())
            <div class="mx-6 mt-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $isEdit ? route('superadmin.users.update', $user) : route('superadmin.users.store') }}"
              class="p-6 space-y-5">
            @csrf
            @if($isEdit) @method('PUT') @endif

            <div>
                <label for="name" class="block text-xs font-medium text-gray-500 mb-1">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="{{ $inputClass }}">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="email" class="block text-xs font-medium text-gray-500 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="{{ $inputClass }}">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-medium text-gray-500 mb-1">Phone (optional)</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="{{ $inputClass }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="role_id" class="block text-xs font-medium text-gray-500 mb-1">Role</label>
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
                        <p class="text-xs text-gray-400 mt-1">You can't change your own role.</p>
                    @endif
                </div>
                <div>
                    <label for="status" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                    <select id="status" name="status" required @disabled($isSelf) class="{{ $inputClass }} {{ $isSelf ? 'opacity-60' : '' }}">
                        @foreach(\App\Http\Controllers\SuperAdmin\UserController::STATUSES as $s)
                            <option value="{{ $s }}" @selected(old('status', $user->status ?? 'active') === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @if($isSelf)
                        <input type="hidden" name="status" value="{{ $user->status }}">
                        <p class="text-xs text-gray-400 mt-1">You can't change your own status.</p>
                    @endif
                </div>
            </div>

            @unless($isEdit)
                <div class="border-t border-gray-100 pt-5">
                    <p class="text-xs text-gray-500 mb-3">Password (optional). Leave both blank and a random one will be generated and shown once after saving.</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-xs font-medium text-gray-500 mb-1">Password</label>
                            <input id="password" type="password" name="password" autocomplete="new-password" class="{{ $inputClass }}">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-medium text-gray-500 mb-1">Confirm password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="{{ $inputClass }}">
                        </div>
                    </div>
                </div>
            @endunless

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('superadmin.users.index') }}" class="px-4 py-2 text-sm rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2 text-sm rounded-lg bg-slate-900 text-white hover:bg-slate-800 font-medium">
                    {{ $isEdit ? 'Save changes' : 'Create account' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection