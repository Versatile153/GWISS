{{--
    Activity log tools (SweetAlert2).

    On a person's page:
        @include('superadmin.activity._log-tools', ['person' => $person, 'kind' => $kind, 'scope' => $scope, 'event' => $event])

    On the list page (prune only):
        @include('superadmin.activity._log-tools', ['showPrune' => true])

    Row markup for the logs table is in the instructions (checkbox + delete button).
--}}
@php
    $person    = $person ?? null;
    $showPrune = $showPrune ?? false;
    $routeKind = ($kind ?? 'user') === 'super-admin' ? 'super-admin' : 'user';
@endphp

<div class="flex flex-wrap items-center gap-2 text-sm font-medium">
    @if($person)
        <a href="{{ route('superadmin.activity.export', ['kind' => $routeKind, 'id' => $person->id, 'scope' => $scope ?? 'by', 'event' => $event ?? null]) }}"
           class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50">Export CSV</a>

        <button type="button" id="log-delete-selected" disabled
                class="px-3 py-1.5 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 disabled:opacity-40 disabled:cursor-not-allowed">
            Delete selected (<span id="log-selected-count">0</span>)
        </button>

        <button type="button" class="js-log-clear px-3 py-1.5 rounded-lg bg-red-600 text-white hover:bg-red-700"
                data-action="{{ route('superadmin.activity.clear', ['kind' => $routeKind, 'id' => $person->id]) }}"
                data-name="{{ $person->name }}"
                data-scope="{{ $scope ?? 'by' }}"
                data-event="{{ $event ?? '' }}">Clear logs</button>
    @endif

    @if($showPrune)
        <button type="button" id="log-prune"
                data-action="{{ route('superadmin.activity.prune') }}"
                data-options='@json(\App\Http\Controllers\SuperAdmin\ActivityLogController::PRUNE_DAYS)'
                class="px-3 py-1.5 rounded-lg border border-red-200 text-red-700 hover:bg-red-50">Prune old logs</button>
    @endif
</div>

@once
    {{-- One hidden form drives every log action --}}
    <form id="log-form" method="POST" style="display:none">
        @csrf @method('DELETE')
    </form>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const start = () => {
            const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });
            const logForm = document.getElementById('log-form');

            const submitLog = (action, fields = {}) => {
                logForm.action = action;
                logForm.querySelectorAll('input[data-extra]').forEach((i) => i.remove());
                Object.entries(fields).forEach(([name, value]) => {
                    (Array.isArray(value) ? value : [value]).forEach((v) => {
                        const i = document.createElement('input');
                        i.type = 'hidden'; i.name = name; i.value = v; i.dataset.extra = '1';
                        logForm.appendChild(i);
                    });
                });
                logForm.submit();
            };

            /* Flash messages. Skipped when the account-actions partial is on the page, because it already shows them. */
            const actionsPartialPresent = !!document.querySelector('form.js-confirm, button.js-reset');
            if (!actionsPartialPresent) {
                @if(session('success') && !session('generated_password'))
                    Toast.fire({ icon: 'success', title: @json(session('success')) });
                @endif
                @if(session('error'))
                    Swal.fire({ icon: 'error', title: 'Something went wrong', text: @json(session('error')), confirmButtonColor: '#0f172a' });
                @endif
            }

            /* Row checkboxes */
            const boxes   = () => [...document.querySelectorAll('.js-log-check')];
            const checked = () => boxes().filter((b) => b.checked);
            const delBtn  = document.getElementById('log-delete-selected');
            const counter = document.getElementById('log-selected-count');
            const refresh = () => {
                const n = checked().length;
                if (counter) counter.textContent = n;
                if (delBtn) delBtn.disabled = n === 0;
                const all = document.getElementById('log-check-all');
                if (all) all.checked = n > 0 && n === boxes().length;
            };
            document.addEventListener('change', (e) => {
                if (e.target.id === 'log-check-all') { boxes().forEach((b) => (b.checked = e.target.checked)); refresh(); }
                else if (e.target.classList.contains('js-log-check')) refresh();
            });

            /* Delete selected */
            delBtn?.addEventListener('click', () => {
                const ids = checked().map((b) => b.value);
                if (!ids.length) return;
                Swal.fire({
                    icon: 'warning',
                    title: `Delete ${ids.length} log ${ids.length === 1 ? 'entry' : 'entries'}?`,
                    text: 'This cannot be undone.',
                    showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#dc2626', reverseButtons: true,
                }).then((r) => { if (r.isConfirmed) submitLog(@json(route('superadmin.activity.logs.bulk')), { ids }); });
            });

            /* Delete one row */
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('.js-log-delete');
                if (!btn) return;
                Swal.fire({
                    icon: 'warning', title: 'Delete this log entry?', text: 'This cannot be undone.',
                    showCancelButton: true, confirmButtonText: 'Yes, delete', confirmButtonColor: '#dc2626', reverseButtons: true, focusCancel: true,
                }).then((r) => { if (r.isConfirmed) submitLog(btn.dataset.action); });
            });

            /* Clear a person's logs (typed confirmation) */
            document.querySelectorAll('.js-log-clear').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const what = btn.dataset.scope === 'on' ? 'activity done to' : 'activity by';
                    Swal.fire({
                        icon: 'error',
                        title: 'Clear logs?',
                        html: `<p style="font-size:14px;color:#6b7280">This permanently deletes all ${what} <b>${esc(btn.dataset.name)}</b>${btn.dataset.event ? ` (event: <b>${esc(btn.dataset.event)}</b>)` : ''}. Type <b>CLEAR</b> to confirm.</p>`,
                        input: 'text',
                        inputPlaceholder: 'CLEAR',
                        showCancelButton: true,
                        confirmButtonText: 'Clear logs',
                        confirmButtonColor: '#dc2626',
                        reverseButtons: true,
                        preConfirm: (v) => (v === 'CLEAR' ? true : (Swal.showValidationMessage('Type CLEAR to confirm.'), false)),
                    }).then((r) => {
                        if (r.isConfirmed) submitLog(btn.dataset.action, { scope: btn.dataset.scope, event: btn.dataset.event });
                    });
                });
            });

            /* Prune old logs */
            const prune = document.getElementById('log-prune');
            prune?.addEventListener('click', () => {
                const days = JSON.parse(prune.dataset.options);
                const inputOptions = Object.fromEntries(days.map((d) => [d, `Older than ${d} days`]));
                Swal.fire({
                    icon: 'warning',
                    title: 'Prune old logs',
                    text: 'Deletes matching entries across all accounts. This cannot be undone.',
                    input: 'select',
                    inputOptions,
                    inputValue: days[1] ?? days[0],
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    confirmButtonColor: '#dc2626',
                    reverseButtons: true,
                }).then((r) => { if (r.isConfirmed) submitLog(prune.dataset.action, { days: r.value }); });
            });
        };

        // Reuse SweetAlert if another partial already loaded it, otherwise load it.
        if (window.Swal) start();
        else {
            const s = document.createElement('script');
            s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
            s.onload = start;
            document.head.appendChild(s);
        }
    });
    </script>
    @endpush
@endonce wher do i create this