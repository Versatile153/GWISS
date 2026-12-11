{{--
    Activity log tools (SweetAlert2).
    Location: resources/views/superadmin/activity/_log-tools.blade.php

    On a person's page:
        @include('superadmin.activity._log-tools', ['person' => $person, 'kind' => $kind, 'scope' => $scope, 'event' => $event])

    On the list page (prune + export everything):
        @include('superadmin.activity._log-tools', ['showPrune' => true, 'showExportAll' => true])

    Each row of the logs table needs:
        <input type="checkbox" class="js-log-check" value="{{ $log->id }}">
        <button type="button" class="js-log-view" data-url="{{ route('superadmin.activity.logs.show', $log->id) }}">View</button>
        <button type="button" class="js-log-delete" data-action="{{ route('superadmin.activity.logs.destroy', $log->id) }}">Delete</button>
--}}
@php
    $person        = $person ?? null;
    $showPrune     = $showPrune ?? false;
    $showExportAll = $showExportAll ?? false;
    $routeKind     = ($kind ?? 'user') === 'super-admin' ? 'super-admin' : 'user';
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

    @if($showExportAll)
        <a href="{{ route('superadmin.activity.export-all') }}"
           class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50">Export all logs</a>
    @endif

    @if($showPrune)
        <button type="button" id="log-prune"
                data-action="{{ route('superadmin.activity.prune') }}"
                data-options='@json(\App\Http\Controllers\SuperAdmin\ActivityLogController::PRUNE_DAYS)'
                data-events='@json(\App\Http\Controllers\SuperAdmin\ActivityLogController::PRUNE_EVENTS)'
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
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3500, timerProgressBar: true });
            const logForm = document.getElementById('log-form');

            const submitLog = (action, fields = {}) => {
                logForm.action = action;
                logForm.querySelectorAll('input[data-extra]').forEach((i) => i.remove());
                Object.entries(fields).forEach(([name, value]) => {
                    (Array.isArray(value) ? value : [value]).forEach((v) => {
                        const i = document.createElement('input');
                        i.type = 'hidden'; i.name = name; i.value = v ?? ''; i.dataset.extra = '1';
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

            /* View one entry (loaded as JSON) */
            document.addEventListener('click', async (e) => {
                const btn = e.target.closest('.js-log-view');
                if (!btn) return;
                try {
                    const res = await fetch(btn.dataset.url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!res.ok) throw new Error(res.status);
                    const d = await res.json();
                    const row = (k, v) => v ? `<tr><td style="padding:4px 12px 4px 0;color:#64748b;white-space:nowrap">${k}</td><td style="padding:4px 0;color:#0f172a;font-weight:600">${esc(v)}</td></tr>` : '';
                    const props = d.properties && Object.keys(d.properties).length
                        ? `<pre style="margin-top:12px;max-height:260px;overflow:auto;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px;font-size:12px;white-space:pre-wrap">${esc(JSON.stringify(d.properties, null, 2))}</pre>`
                        : '<p style="margin-top:12px;color:#94a3b8">No extra data recorded.</p>';
                    Swal.fire({
                        title: `Entry #${esc(d.id)}`,
                        width: 640,
                        confirmButtonColor: '#0f172a',
                        confirmButtonText: 'Close',
                        html: `<div style="text-align:left;font-size:13px"><table>${row('When', d.date)}${row('Done by', d.actor)}${row('Event', d.event)}${row('Log', d.log)}${row('Record', d.subject)}${row('Description', d.description)}</table>${props}${d.protected ? '<p style="margin-top:10px;color:#b45309;font-size:12px">Protected entry: it cannot be deleted.</p>' : ''}</div>`,
                    });
                } catch (err) {
                    Swal.fire({ icon: 'error', title: 'Could not load entry', confirmButtonColor: '#0f172a' });
                }
            });

            /* Clear a person's logs (optional date range + typed confirmation) */
            document.querySelectorAll('.js-log-clear').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const what = btn.dataset.scope === 'on' ? 'activity done to' : 'activity by';
                    const dateStyle = 'margin:4px 0;width:auto;font-size:14px';
                    Swal.fire({
                        icon: 'error',
                        title: 'Clear logs?',
                        html: `<p style="font-size:14px;color:#6b7280">This permanently deletes ${what} <b>${esc(btn.dataset.name)}</b>${btn.dataset.event ? ` (event: <b>${esc(btn.dataset.event)}</b>)` : ''}. Leave the dates empty to clear everything.</p>
                               <div style="display:flex;gap:12px;justify-content:center;margin:10px 0;font-size:13px;color:#475569">
                                   <label>From<br><input id="clear-from" type="date" class="swal2-input" style="${dateStyle}"></label>
                                   <label>To<br><input id="clear-to" type="date" class="swal2-input" style="${dateStyle}"></label>
                               </div>
                               <p style="font-size:14px;color:#6b7280">Type <b>CLEAR</b> to confirm.</p>
                               <input id="clear-confirm" class="swal2-input" placeholder="CLEAR" autocomplete="off">`,
                        showCancelButton: true,
                        confirmButtonText: 'Clear logs',
                        confirmButtonColor: '#dc2626',
                        reverseButtons: true,
                        preConfirm: () => {
                            if (document.getElementById('clear-confirm').value !== 'CLEAR') {
                                Swal.showValidationMessage('Type CLEAR to confirm.');
                                return false;
                            }
                            return { from: document.getElementById('clear-from').value, to: document.getElementById('clear-to').value };
                        },
                    }).then((r) => {
                        if (r.isConfirmed) submitLog(btn.dataset.action, { scope: btn.dataset.scope, event: btn.dataset.event, from: r.value.from, to: r.value.to });
                    });
                });
            });

            /* Prune old logs (age + optional event type) */
            const prune = document.getElementById('log-prune');
            prune?.addEventListener('click', () => {
                const days   = JSON.parse(prune.dataset.options);
                const events = JSON.parse(prune.dataset.events);
                const selectStyle = 'display:flex;margin:8px auto;width:80%';
                const dayOpts   = days.map((d) => `<option value="${d}" ${d === (days[1] ?? days[0]) ? 'selected' : ''}>Older than ${d} days</option>`).join('');
                const eventOpts = Object.entries(events).map(([v, l]) => `<option value="${esc(v)}">${esc(l)}</option>`).join('');
                Swal.fire({
                    icon: 'warning',
                    title: 'Prune old logs',
                    html: `<p style="font-size:14px;color:#6b7280">Deletes matching entries across all accounts. Records of deletions and exports are always kept. This cannot be undone.</p>
                           <select id="prune-days" class="swal2-select" style="${selectStyle}">${dayOpts}</select>
                           <select id="prune-event" class="swal2-select" style="${selectStyle}">${eventOpts}</select>`,
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    confirmButtonColor: '#dc2626',
                    reverseButtons: true,
                    preConfirm: () => ({ days: document.getElementById('prune-days').value, event: document.getElementById('prune-event').value }),
                }).then((r) => { if (r.isConfirmed) submitLog(prune.dataset.action, r.value); });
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
@endonce