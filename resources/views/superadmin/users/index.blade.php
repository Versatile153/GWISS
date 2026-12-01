@extends('superadmin.layouts.app')

@section('title', 'Manage Users')

@section('content')
<div x-data="{
    open: false,
    userData: null,
    activities: [],
    loading: false,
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
    }
}" class="h-full">

    {{-- Flash messages are shown with SweetAlert (see scripts at the bottom). --}}

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="text-xs uppercase tracking-wider text-gray-500">Total users</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['total'] }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="text-xs uppercase tracking-wider text-gray-500">Admins</div>
            <div class="text-2xl font-bold text-gray-900 mt-1">{{ $counts['admins'] }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="text-xs uppercase tracking-wider text-gray-500">Suspended</div>
            <div class="text-2xl font-bold text-red-600 mt-1">{{ $counts['suspended'] }}</div>
        </div>
    </div>

    {{-- Filters and Search --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" action="{{ route('superadmin.users.index') }}" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-xs font-medium text-gray-500 mb-1">Search Users</label>
                <input type="text" name="q" value="{{ $q }}" placeholder="Search by name, email or phone..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 outline-none text-sm transition">
            </div>
            <div class="w-full md:w-52">
                <label class="block text-xs font-medium text-gray-500 mb-1">Role</label>
                <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 outline-none text-sm bg-white">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" @selected($roleId == $role->id)>{{ $role->label ?: $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-full md:w-44">
                <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 outline-none text-sm bg-white">
                    <option value="">All</option>
                    @foreach(\App\Http\Controllers\SuperAdmin\UserController::STATUSES as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-6 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition text-sm font-medium">Filter</button>
                @if($q !== '' || $roleId || $status)
                    <a href="{{ route('superadmin.users.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition text-sm font-medium">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex flex-wrap gap-3 justify-between items-center">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">System Users</h2>
                <p class="text-sm text-gray-500 mt-1">All registered accounts (Students, Parents, Staff, Admins).</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full">{{ $users->total() }} Total</span>
                @if($adminRoleId)
                    <a href="{{ route('superadmin.users.create', ['role' => $adminRoleId]) }}"
                       class="px-4 py-2 bg-yellow-500 text-slate-900 rounded-lg hover:bg-yellow-400 transition text-sm font-semibold">+ Add Admin</a>
                @endif
                <a href="{{ route('superadmin.users.create') }}"
                   class="px-4 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition text-sm font-semibold">+ Add User</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase tracking-wider border-b border-gray-100 bg-gray-50">
                        <th class="px-6 py-4 font-medium">User</th>
                        <th class="px-6 py-4 font-medium">Role</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium">Joined</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($users as $user)
                        @php
                            $isSelf      = auth()->id() === $user->id;
                            $isAdmin     = $user->role?->name === 'admin';
                            $isSuspended = $user->status === 'suspended';
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 text-yellow-500 flex items-center justify-center font-bold mr-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">
                                            {{ $user->name }}
                                            @if($isSelf)<span class="text-xs text-gray-400">(you)</span>@endif
                                        </div>
                                        <div class="text-gray-500 text-xs">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            {{-- Role: inline change (confirmed with SweetAlert) --}}
                            <td class="px-6 py-4">
                                @if($isSelf)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ $user->role?->label ?: $user->role?->name ?: 'No Role' }}</span>
                                @else
                                    <form method="POST" action="{{ route('superadmin.users.role', $user) }}" class="js-role-form" data-name="{{ $user->name }}">
                                        @csrf @method('PATCH')
                                        <select name="role_id" data-original="{{ $user->role_id }}"
                                                class="js-role-select text-xs font-semibold rounded-full border-0 py-1 pl-3 pr-8 cursor-pointer {{ $isAdmin ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-700' }}">
                                            @unless($user->role)<option value="" selected disabled>No Role</option>@endunless
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" @selected($user->role_id === $role->id)>{{ $role->label ?: $role->name }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                @if($isSuspended)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Suspended</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">Active</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-gray-500 whitespace-nowrap">{{ $user->created_at->format('M d, Y') }}</td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap justify-end gap-2 text-xs font-medium">
                                    <button type="button" @click="fetchUser('{{ route('superadmin.users.show', $user) }}')"
                                            class="px-2.5 py-1 rounded-md border border-gray-200 text-gray-700 hover:bg-gray-50">Activity</button>

                                    <a href="{{ route('superadmin.users.edit', $user) }}"
                                       class="px-2.5 py-1 rounded-md border border-gray-200 text-gray-700 hover:bg-gray-50">Edit</a>

                                    @if(!$isSelf)
                                        @if(!$isAdmin && $adminRoleId)
                                            <form method="POST" action="{{ route('superadmin.users.role', $user) }}" class="js-confirm"
                                                  data-icon="question"
                                                  data-title="Make {{ $user->name }} an admin?"
                                                  data-text="They will get full admin access to the system."
                                                  data-confirm="Yes, make admin"
                                                  data-color="#ca8a04">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="role_id" value="{{ $adminRoleId }}">
                                                <button class="px-2.5 py-1 rounded-md bg-yellow-100 text-yellow-800 hover:bg-yellow-200">Make admin</button>
                                            </form>
                                        @endif

                                        <button type="button" class="js-reset px-2.5 py-1 rounded-md border border-gray-200 text-gray-700 hover:bg-gray-50"
                                                data-action="{{ route('superadmin.users.reset-password', $user) }}"
                                                data-name="{{ $user->name }}">Reset password</button>

                                        @if($isSuspended)
                                            <form method="POST" action="{{ route('superadmin.users.activate', $user) }}" class="js-confirm"
                                                  data-icon="question"
                                                  data-title="Reactivate {{ $user->name }}?"
                                                  data-text="They will be able to sign in again."
                                                  data-confirm="Yes, reactivate"
                                                  data-color="#16a34a">
                                                @csrf @method('PATCH')
                                                <button class="px-2.5 py-1 rounded-md bg-green-100 text-green-700 hover:bg-green-200">Reactivate</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('superadmin.users.suspend', $user) }}" class="js-confirm"
                                                  data-icon="warning"
                                                  data-title="Suspend {{ $user->name }}?"
                                                  data-text="They will be signed out immediately and blocked from signing in."
                                                  data-confirm="Yes, suspend"
                                                  data-color="#ea580c">
                                                @csrf @method('PATCH')
                                                <button class="px-2.5 py-1 rounded-md bg-orange-100 text-orange-700 hover:bg-orange-200">Suspend</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('superadmin.users.destroy', $user) }}" class="js-confirm"
                                              data-icon="error"
                                              data-title="Delete {{ $user->name }}?"
                                              data-text="This permanently removes the account and its student, staff and parent profiles. This cannot be undone. If you only want to block access, suspend it instead."
                                              data-confirm="Yes, delete"
                                              data-color="#dc2626">
                                            @csrf @method('DELETE')
                                            <button class="px-2.5 py-1 rounded-md bg-red-100 text-red-700 hover:bg-red-200">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                No users found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- Hidden form used by the SweetAlert "Reset password" prompt --}}
    <form id="reset-form" method="POST" class="hidden" style="display:none">
        @csrf @method('PATCH')
        <input type="hidden" name="password">
        <input type="hidden" name="password_confirmation">
    </form>

    {{-- Slide-over Drawer for User Details --}}
    <div x-show="open" class="fixed inset-0 z-40 overflow-hidden" style="display: none;" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
        <div class="absolute inset-0 overflow-hidden">
            <div x-show="open" x-transition:enter="ease-in-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="open = false"></div>

            <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500 sm:duration-700" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transform transition ease-in-out duration-500 sm:duration-700" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="pointer-events-auto w-screen max-w-md">
                    <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-xl">

                        <div class="px-6 py-6 bg-slate-900 text-white">
                            <div class="flex items-start justify-between">
                                <h2 class="text-lg font-medium" id="slide-over-title">User Profile</h2>
                                <div class="ml-3 flex h-7 items-center">
                                    <button type="button" class="rounded-md bg-slate-800 text-slate-400 hover:text-white focus:outline-none" @click="open = false">
                                        <span class="sr-only">Close panel</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-6" x-show="!loading && userData">
                                <div class="flex items-center">
                                    <div class="w-16 h-16 rounded-full bg-yellow-500 text-slate-900 flex items-center justify-center text-2xl font-bold" x-text="userData ? userData.name.charAt(0) : ''"></div>
                                    <div class="ml-4">
                                        <h3 class="text-xl font-bold text-white" x-text="userData ? userData.name : ''"></h3>
                                        <p class="text-sm text-slate-300" x-text="userData ? userData.email : ''"></p>
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
                                    <div class="bg-slate-800 p-3 rounded-lg">
                                        <span class="block text-slate-400 text-xs uppercase tracking-wider">Role</span>
                                        <span class="font-medium" x-text="userData && userData.role ? userData.role.name : 'None'"></span>
                                    </div>
                                    <div class="bg-slate-800 p-3 rounded-lg">
                                        <span class="block text-slate-400 text-xs uppercase tracking-wider">Joined</span>
                                        <span class="font-medium" x-text="userData ? userData.created_at_formatted : ''"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div x-show="loading" class="flex-1 flex justify-center items-center">
                            <svg class="animate-spin h-8 w-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>

                        <div class="flex-1 px-6 py-6" x-show="!loading && userData">
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-6">Recent Activity Log</h3>
                            <div class="flow-root">
                                <ul role="list" class="-mb-8">
                                    <template x-for="(activity, index) in activities" :key="activity.id">
                                        <li>
                                            <div class="relative pb-8">
                                                <span x-show="index !== activities.length - 1" class="absolute left-4 top-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                                <div class="relative flex space-x-3">
                                                    <div>
                                                        <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white bg-blue-100 text-blue-600"
                                                              :class="{
                                                                  'bg-green-100 text-green-600': ['created','reactivated'].includes(activity.event),
                                                                  'bg-red-100 text-red-600': ['deleted','suspended'].includes(activity.event),
                                                                  'bg-yellow-100 text-yellow-700': ['role_changed','password_reset'].includes(activity.event)
                                                              }">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </span>
                                                    </div>
                                                    <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                                        <div>
                                                            <p class="text-sm text-gray-500">
                                                                <span class="font-medium text-gray-900" x-text="activity.description"></span>
                                                            </p>
                                                            <p class="text-xs text-gray-400 mt-1" x-text="activity.time_ago"></p>
                                                            <template x-if="activity.changes && Object.keys(activity.changes).length">
                                                                <div class="mt-2 bg-gray-50 p-2 rounded border border-gray-100 text-xs font-mono text-gray-600">
                                                                    <template x-for="(val, key) in activity.changes" :key="key">
                                                                        <div><span class="text-gray-900 font-bold" x-text="key"></span>: <span class="text-green-600" x-text="val"></span></div>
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
                                        <div class="text-center text-gray-500 text-sm py-4">No activity recorded for this user yet.</div>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    });

    /* ---------- Flash messages ---------- */
    @if(session('generated_password'))
        const tempPassword = @json(session('generated_password'));
        Swal.fire({
            icon: 'success',
            title: 'Temporary password',
            html: `
                <p style="margin-bottom:12px;font-size:14px;color:#6b7280">Shown only once. Share it securely and ask the user to change it after signing in.</p>
                <div style="display:flex;gap:8px;justify-content:center;align-items:center">
                    <code id="tmp-pass" style="background:#f3f4f6;border:1px solid #e5e7eb;border-radius:8px;padding:8px 14px;font-size:18px;user-select:all">${esc(tempPassword)}</code>
                    <button type="button" id="tmp-copy" class="swal2-confirm swal2-styled" style="margin:0;padding:8px 14px;font-size:13px">Copy</button>
                </div>`,
            confirmButtonText: 'Done',
            confirmButtonColor: '#0f172a',
            allowOutsideClick: false,
            didOpen: () => {
                document.getElementById('tmp-copy').addEventListener('click', async (e) => {
                    try { await navigator.clipboard.writeText(tempPassword); e.target.textContent = 'Copied'; }
                    catch (_) { e.target.textContent = 'Press Ctrl+C'; }
                });
            },
        }).then(() => @if(session('success')) Toast.fire({ icon: 'success', title: @json(session('success')) }) @else null @endif);
    @elseif(session('success'))
        Toast.fire({ icon: 'success', title: @json(session('success')) });
    @endif

    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Something went wrong', text: @json(session('error')), confirmButtonColor: '#0f172a' });
    @endif

    @if($errors->any())
        Swal.fire({ icon: 'error', title: 'Please check the details', text: @json($errors->first()), confirmButtonColor: '#0f172a' });
    @endif

    /* ---------- Confirm-then-submit forms (make admin, suspend, reactivate, delete) ---------- */
    document.querySelectorAll('form.js-confirm').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();

            Swal.fire({
                icon: form.dataset.icon || 'question',
                title: form.dataset.title,
                text: form.dataset.text,
                showCancelButton: true,
                confirmButtonText: form.dataset.confirm || 'Yes',
                confirmButtonColor: form.dataset.color || '#0f172a',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: form.dataset.icon === 'error',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = '1';
                    form.submit();
                }
            });
        });
    });

    /* ---------- Inline role dropdown ---------- */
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
                confirmButtonColor: '#0f172a',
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

    /* ---------- Reset password prompt ---------- */
    const resetForm = document.getElementById('reset-form');

    document.querySelectorAll('button.js-reset').forEach((btn) => {
        btn.addEventListener('click', () => {
            Swal.fire({
                title: 'Reset password',
                html: `
                    <p style="font-size:14px;color:#6b7280;margin-bottom:12px">for <b>${esc(btn.dataset.name)}</b>. Leave both fields blank to generate a random password. They will be signed out everywhere.</p>
                    <input id="rp-pass" type="password" class="swal2-input" placeholder="New password (optional, min 8)" autocomplete="new-password">
                    <input id="rp-conf" type="password" class="swal2-input" placeholder="Confirm password" autocomplete="new-password">`,
                showCancelButton: true,
                confirmButtonText: 'Reset password',
                confirmButtonColor: '#0f172a',
                reverseButtons: true,
                focusConfirm: false,
                preConfirm: () => {
                    const pass = document.getElementById('rp-pass').value;
                    const conf = document.getElementById('rp-conf').value;
                    if (pass !== '' && pass.length < 8) {
                        Swal.showValidationMessage('Password must be at least 8 characters.');
                        return false;
                    }
                    if (pass !== conf) {
                        Swal.showValidationMessage('Passwords do not match.');
                        return false;
                    }
                    return { pass, conf };
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    resetForm.action = btn.dataset.action;
                    resetForm.querySelector('[name=password]').value = result.value.pass;
                    resetForm.querySelector('[name=password_confirmation]').value = result.value.conf;
                    resetForm.submit();
                }
            });
        });
    });
});
</script>
@endpush