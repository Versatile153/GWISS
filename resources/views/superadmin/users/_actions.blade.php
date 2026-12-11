{{--
    Reusable account actions (SweetAlert2), GWISS styling.
    Usage:  @include('superadmin.users._actions', ['user' => $person, 'adminRoleId' => $adminRoleId])
    Optional:
      'size'        => 'sm' (default, table rows) or 'md' (page headers)
      'align'       => 'start' (default) or 'end'
      'activityUrl' => adds an "Activity" button that opens the slide-over (needs the Alpine fetchUser() on the page)
--}}
@php
    $size        = $size ?? 'sm';
    $align       = $align ?? 'start';
    $activityUrl = $activityUrl ?? null;
    $btn         = ($size === 'md' ? 'px-3 py-1.5 text-sm' : 'px-2.5 py-1 text-xs')
                 . ' rounded-md font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-crimson';
    $neutral     = $btn . ' border border-slate-200 text-slate-700 hover:border-navy hover:bg-slate-50';
    $isSelf      = auth()->id() === $user->id;
    $isAdmin     = $user->role?->name === 'admin';
    $isSuspended = $user->status === 'suspended';
@endphp

<div class="flex flex-wrap items-center gap-2 {{ $align === 'end' ? 'justify-end' : '' }}">
    @if ($activityUrl)
        <button type="button" @click="fetchUser('{{ $activityUrl }}')" class="{{ $neutral }}">Activity</button>
    @endif

    <a href="{{ route('superadmin.users.edit', $user) }}" class="{{ $neutral }}">Edit</a>

    @unless($isSelf)
        @if(!$isAdmin && !empty($adminRoleId))
            <form method="POST" action="{{ route('superadmin.users.role', $user) }}" class="js-confirm"
                  data-icon="question"
                  data-title="Make {{ $user->name }} an admin?"
                  data-text="They will get full admin access to the system."
                  data-confirm="Yes, make admin" data-color="#06304F">
                @csrf @method('PATCH')
                <input type="hidden" name="role_id" value="{{ $adminRoleId }}">
                <button class="{{ $btn }} bg-navy/5 text-navy hover:bg-navy/10">Make admin</button>
            </form>
        @endif

        <button type="button" class="js-reset {{ $neutral }}"
                data-action="{{ route('superadmin.users.reset-password', $user) }}"
                data-name="{{ $user->name }}">Reset password</button>

        @if (\Illuminate\Support\Facades\Route::has('superadmin.users.sign-out'))
            <form method="POST" action="{{ route('superadmin.users.sign-out', $user) }}" class="js-confirm"
                  data-icon="question"
                  data-title="Sign {{ $user->name }} out everywhere?"
                  data-text="Their current sessions end now. They can sign in again with their password."
                  data-confirm="Yes, sign out" data-color="#06304F">
                @csrf @method('PATCH')
                <button class="{{ $neutral }}">Sign out</button>
            </form>
        @endif

        @if($isSuspended)
            <form method="POST" action="{{ route('superadmin.users.activate', $user) }}" class="js-confirm"
                  data-icon="question"
                  data-title="Reactivate {{ $user->name }}?"
                  data-text="They will be able to sign in again."
                  data-confirm="Yes, reactivate" data-color="#059669">
                @csrf @method('PATCH')
                <button class="{{ $btn }} bg-emerald-50 text-emerald-700 hover:bg-emerald-100">Reactivate</button>
            </form>
        @else
            <form method="POST" action="{{ route('superadmin.users.suspend', $user) }}" class="js-confirm"
                  data-icon="warning"
                  data-title="Suspend {{ $user->name }}?"
                  data-text="They will be signed out immediately and blocked from signing in."
                  data-confirm="Yes, suspend" data-color="#F58A2E">
                @csrf @method('PATCH')
                <button class="{{ $btn }} bg-flame/15 text-[#8A4A0B] hover:bg-flame/25">Suspend</button>
            </form>
        @endif

        <form method="POST" action="{{ route('superadmin.users.destroy', $user) }}" class="js-confirm"
              data-icon="error"
              data-title="Delete {{ $user->name }}?"
              data-text="This permanently removes the account and its profiles. This cannot be undone. If you only want to block access, suspend it instead."
              data-confirm="Yes, delete" data-color="#9B0E16">
            @csrf @method('DELETE')
            <button class="{{ $btn }} bg-crimson-50 text-crimson-700 hover:bg-crimson/15">Delete</button>
        </form>
    @endunless
</div>

@once
    {{-- Hidden form used by the reset-password prompt --}}
    <form id="reset-form" method="POST" style="display:none">
        @csrf @method('PATCH')
        <input type="hidden" name="password">
        <input type="hidden" name="password_confirmation">
    </form>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });

        /* Flash messages */
        @if(session('generated_password'))
            const tempPassword = @json(session('generated_password'));
            Swal.fire({
                icon: 'success',
                title: 'Temporary password',
                html: `<p style="margin-bottom:12px;font-size:14px;color:#6b7280">Shown only once. Share it securely and ask the user to change it after signing in.</p>
                       <div style="display:flex;gap:8px;justify-content:center;align-items:center">
                         <code style="background:#f3f4f6;border:1px solid #e5e7eb;border-radius:8px;padding:8px 14px;font-size:18px;user-select:all">${esc(tempPassword)}</code>
                         <button type="button" id="tmp-copy" class="swal2-confirm swal2-styled" style="margin:0;padding:8px 14px;font-size:13px">Copy</button>
                       </div>`,
                confirmButtonText: 'Done',
                confirmButtonColor: '#06304F',
                allowOutsideClick: false,
                didOpen: () => document.getElementById('tmp-copy').addEventListener('click', async (e) => {
                    try { await navigator.clipboard.writeText(tempPassword); e.target.textContent = 'Copied'; }
                    catch (_) { e.target.textContent = 'Press Ctrl+C'; }
                }),
            });
        @elseif(session('success'))
            Toast.fire({ icon: 'success', title: @json(session('success')) });
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Something went wrong', text: @json(session('error')), confirmButtonColor: '#06304F' });
        @endif

        /* Confirm-then-submit (delegated, so it works anywhere the partial is used) */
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
                focusCancel: form.dataset.icon === 'error',
            }).then((r) => { if (r.isConfirmed) { form.dataset.confirmed = '1'; form.submit(); } });
        });

        /* Reset password prompt */
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('button.js-reset');
            if (!btn) return;
            Swal.fire({
                title: 'Reset password',
                html: `<p style="font-size:14px;color:#6b7280;margin-bottom:12px">for <b>${esc(btn.dataset.name)}</b>. Leave both blank to generate a random password. They will be signed out everywhere.</p>
                       <input id="rp-pass" type="password" class="swal2-input" placeholder="New password (optional, min 8)" autocomplete="new-password">
                       <input id="rp-conf" type="password" class="swal2-input" placeholder="Confirm password" autocomplete="new-password">`,
                showCancelButton: true,
                confirmButtonText: 'Reset password',
                confirmButtonColor: '#06304F',
                reverseButtons: true,
                focusConfirm: false,
                preConfirm: () => {
                    const pass = document.getElementById('rp-pass').value;
                    const conf = document.getElementById('rp-conf').value;
                    if (pass !== '' && pass.length < 8) { Swal.showValidationMessage('Password must be at least 8 characters.'); return false; }
                    if (pass !== conf) { Swal.showValidationMessage('Passwords do not match.'); return false; }
                    return { pass, conf };
                },
            }).then((r) => {
                if (!r.isConfirmed) return;
                const f = document.getElementById('reset-form');
                f.action = btn.dataset.action;
                f.querySelector('[name=password]').value = r.value.pass;
                f.querySelector('[name=password_confirmation]').value = r.value.conf;
                f.submit();
            });
        });
    });
    </script>
    @endpush
@endonce