<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MessageController extends Controller
{
    /* ============================================================
     |  LAYOUT RESOLUTION
     |  ------------------------------------------------------------------
     |  Every role gets its own chrome. Never fall back to the
     |  super-admin layout — that was the original bug.
     * ============================================================ */

    protected function layout(): string
    {
        if (auth('super_admin')->check()) {
            return 'superadmin.layouts.app';
        }

        $user = auth()->user();
        if (! $user) {
            return 'layouts.app';
        }

        return match ($this->roleOf($user)) {
            'super_admin' => 'superadmin.layouts.app',
            'admin'       => 'layouts.admin',
            'staff'       => 'layouts.dashboard',
            'parent'      => 'layouts.parent',
            'student'     => 'layouts.student',
            default       => 'layouts.app',
        };
    }

    /**
     * Detect a user's role regardless of how the app stores it.
     * Order of precedence:
     *   1. super_admin guard
     *   2. spatie-style hasRole()
     *   3. plain $user->role column
     *   4. getDashboardRoute() helper (same one /dashboard uses)
     */
    protected function roleOf(?User $user = null): ?string
    {
        $user = $user ?? auth()->user();
        if (! $user) {
            return null;
        }

        if (auth('super_admin')->check()) {
            return 'super_admin';
        }

        if (method_exists($user, 'hasRole')) {
            foreach (['super_admin', 'admin', 'staff', 'parent', 'student'] as $r) {
                try {
                    if ($user->hasRole($r)) {
                        return $r;
                    }
                } catch (\Throwable $e) {
                    // hasRole() may require a role object in some setups — skip.
                    break;
                }
            }
        }

        if (! empty($user->role) && is_string($user->role)) {
            return $user->role;
        }

        if (method_exists($user, 'getDashboardRoute')) {
            return match ($user->getDashboardRoute()) {
                'superadmin.dashboard'     => 'super_admin',
                'portal.admin.dashboard'   => 'admin',
                'portal.staff.dashboard'   => 'staff',
                'portal.parent.dashboard'  => 'parent',
                'portal.student.dashboard' => 'student',
                default                    => null,
            };
        }

        return null;
    }

    /* ============================================================
     |  AUDIENCE / RECIPIENT RESOLUTION
     * ============================================================ */

    /**
     * Groups shown in the "Send to" dropdown on the compose form.
     * Keys become option values; label is rendered verbatim.
     */
    protected function audienceGroups(): array
    {
        $role = $this->roleOf();

        $groups = [
            'all_admins' => ['label' => 'All administrators'],
        ];

        if (in_array($role, ['super_admin', 'admin', 'staff'], true)) {
            $groups['all_staff']    = ['label' => 'All staff'];
            $groups['all_students'] = ['label' => 'All students'];
            $groups['all_parents']  = ['label' => 'All parents'];
        }

        if ($role === 'student') {
            $groups['all_students'] = ['label' => 'All students'];
        }

        if ($role === 'parent') {
            $groups['all_staff'] = ['label' => 'All staff'];
        }

        return $groups;
    }

    /**
     * Convert an audience key (or explicit IDs) into a sanitised
     * array of recipient user IDs, excluding the current user.
     */
    protected function recipientIdsForAudience(string $audience, array $explicitIds = []): array
    {
        $me = auth()->id();

        if ($audience === 'selected') {
            return collect($explicitIds)
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0 && $id !== $me)
                ->unique()
                ->values()
                ->all();
        }

        $roleMap = [
            'all_admins'   => 'admin',
            'all_staff'    => 'staff',
            'all_students' => 'student',
            'all_parents'  => 'parent',
        ];

        if (! isset($roleMap[$audience])) {
            return [];
        }

        $role  = $roleMap[$audience];
        $query = User::query()->where('id', '!=', $me);

        // Try spatie-style roles() relation first.
        if (method_exists(User::class, 'roles')) {
            try {
                return $query
                    ->whereHas('roles', fn ($q) => $q->where('name', $role))
                    ->pluck('id')
                    ->all();
            } catch (\Throwable $e) {
                // fall through to plain column
            }
        }

        // Fall back to a plain `role` column.
        try {
            return $query->where('role', $role)->pluck('id')->all();
        } catch (\Throwable $e) {
            Log::warning('MessageController: could not resolve audience', [
                'audience' => $audience,
                'error'    => $e->getMessage(),
            ]);
            return [];
        }
    }

    /* ============================================================
     |  INBOX
     * ============================================================ */

    public function index()
    {
        $me = auth()->user();

        $conversations = Conversation::forUser($me->id)
            ->with(['participants', 'latestMessage'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->unreadFor($me->id)])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('messages.index', [
            'layout'        => $this->layout(),
            'conversations' => $conversations,
        ]);
    }

    /* ============================================================
     |  COMPOSE
     * ============================================================ */

    public function create(Request $request)
    {
        $me = auth()->user();

        // Optional ?to=USER_ID — pre-pick that recipient.
        $selected = null;
        if ($toId = (int) $request->query('to')) {
            $selected = User::query()
                ->where('id', $toId)
                ->where('id', '!=', $me->id)
                ->first();
        }

        return view('messages.create', [
            'layout'   => $this->layout(),
            'groups'   => $this->audienceGroups(),   // ← was missing
            'selected' => $selected,                  // ← was missing
        ]);
    }

    /**
     * JSON recipient search for the compose autocomplete.
     * Returns [{id, name, label}, ...].
     */
   /* ============================================================
 | Recipient search — bullet-proofed
 * ==========================================================*/
public function recipients(Request $request)
{
    $me    = auth()->user();
    $q     = trim((string) $request->query('q', ''));
    $roles = $this->visibleRolesFor($me);

    // 1) Try the filtered query.
    $users = $this->recipientQuery($me, $q)
        ->when(true, function ($query) use ($roles) {
            $hasColumn   = \Schema::hasColumn('users', 'role');
            $hasRelation = method_exists(\App\Models\User::class, 'roles');

            if ($hasColumn && $hasRelation) {
                // Accept users whose role column matches OR whose spatie role matches
                // OR who have no roles assigned at all (imported students/parents).
                $query->where(function ($w) use ($roles) {
                    $w->whereIn('role', $roles)
                      ->orWhereHas('roles', fn ($r) => $r->whereIn('name', $roles))
                      ->orWhereDoesntHave('roles');
                });
            } elseif ($hasColumn) {
                $query->whereIn('role', $roles);
            } elseif ($hasRelation) {
                $query->where(function ($w) use ($roles) {
                    $w->whereHas('roles', fn ($r) => $r->whereIn('name', $roles))
                      ->orWhereDoesntHave('roles');
                });
            }
            // Neither exists — leave unfiltered, show everyone.
        })
        ->orderBy('name')
        ->limit(50)
        ->get();

    // 2) If the filter excluded everything, fall back to unfiltered.
    if ($users->isEmpty()) {
        $users = $this->recipientQuery($me, $q)->orderBy('name')->limit(50)->get();

        if ($users->isNotEmpty()) {
            Log::warning('MessageController::recipients fell back to unfiltered', [
                'user_id'  => $me->id,
                'role'     => $this->roleOf($me),
                'returned' => $users->count(),
                'q'        => $q,
            ]);
        }
    }

    // 3) If STILL empty, log why — one line tells you the whole story.
    if ($users->isEmpty()) {
        Log::warning('MessageController::recipients returned 0 rows', [
            'user_id'          => $me->id,
            'role'             => $this->roleOf($me),
            'q'                => $q,
            'total_users'      => \App\Models\User::count(),
            'has_role_column'  => \Schema::hasColumn('users', 'role'),
            'has_roles_relation'=> method_exists(\App\Models\User::class, 'roles'),
            'student_count'    => \Schema::hasColumn('users', 'role')
                ? \App\Models\User::where('role', 'student')->count()
                : null,
        ]);
    }

    return response()->json(
        $users->map(fn ($u) => [
            'id'    => $u->id,
            'name'  => $u->name,
            'label' => $this->labelFor($u),
        ])->values()
    );
}

/* ============================================================
 | Helpers
 * ==========================================================*/

protected function recipientQuery($me, string $q)
{
    $query = \App\Models\User::query()
        ->withoutGlobalScopes()            // don't let a scope hide students
        ->where('id', '!=', $me->id);

    if ($q !== '') {
        $query->where(function ($w) use ($q) {
            $w->where('name', 'like', "%{$q}%")
              ->orWhere('email', 'like', "%{$q}%");
        });
    }

    return $query;
}

protected function visibleRolesFor($me): array
{
    return match ($this->roleOf($me)) {
        'super_admin' => ['super_admin', 'admin', 'staff', 'student', 'parent'],
        'admin'       => ['admin', 'staff', 'student', 'parent'],
        'staff'       => ['admin', 'staff', 'student', 'parent'],
        'parent'      => ['admin', 'staff'],
        'student'     => ['admin', 'staff', 'student'],
        default       => ['admin', 'staff'],
    };
}

protected function labelFor($u): string
{
    if (method_exists($u, 'messagingLabel')) {
        try { return $u->messagingLabel(); } catch (\Throwable $e) {}
    }
    if (! empty($u->role) && is_string($u->role)) {
        return ucfirst($u->role);
    }
    if (method_exists($u, 'getRoleNames')) {
        try { return ucfirst($u->getRoleNames()->first() ?? 'User'); } catch (\Throwable $e) {}
    }
    return 'User';
}

    /* ============================================================
     |  STORE (create conversation + first message)
     * ============================================================ */

    public function store(Request $request)
    {
        $me = auth()->user();

        $data = $request->validate([
            'audience'        => ['required', 'string'],
            'recipient_ids'   => ['array'],
            'recipient_ids.*' => ['integer', 'exists:users,id'],
            'subject'         => ['nullable', 'string', 'max:150'],
            'body'            => ['required', 'string', 'max:5000'],
            'attachment'      => ['nullable', 'file', 'max:5120'], // 5 MB
        ]);

        $recipientIds = $this->recipientIdsForAudience(
            $data['audience'],
            $data['recipient_ids'] ?? []
        );

        if (empty($recipientIds)) {
            return back()
                ->withInput()
                ->withErrors(['recipient_ids' => 'Pick at least one recipient.']);
        }

        // Create the conversation. If your table has additional
        // NOT NULL columns (e.g. created_by), add them below.
        $conversation = Conversation::create([
            'subject'         => $data['subject'] ?: null,
            'last_message_at' => now(),
        ]);

        // Attach all participants including the sender.
        $conversation->participants()->sync(
            array_values(array_unique(array_merge([$me->id], $recipientIds)))
        );

        // First message.
        $message = $conversation->messages()->create([
            'sender_id' => $me->id,
            'body'      => $data['body'],
        ]);

        // Optional attachment.
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')
                ->store('messages/attachments', 'public');
            $message->forceFill(['attachment_path' => $path])->save();
        }

        return redirect()
            ->route('messages.show', $conversation)
            ->with('status', 'Message sent.');
    }

    /* ============================================================
     |  THREAD
     * ============================================================ */
public function show(Conversation $conversation)
{
    $this->authorizeParticipant($conversation);

    $conversation->load(['participants', 'messages.sender']);

    // Mark the thread read (per-user, see below).
    if (method_exists($conversation, 'markReadFor')) {
        $conversation->markReadFor(auth()->id());
    }

    $meId     = auth()->id();
    $messages = $conversation->messages->sortBy('created_at')->values();

    // For a one-to-one chat, $other is the other person.
    // For a group conversation (3+ participants), it stays null and
    // the view falls back to the subject.
    $other = null;
    if ($conversation->participants->count() === 2) {
        $other = $conversation->participants->firstWhere('id', '!=', $meId);
    }

    return view('messages.show', [
        'layout'       => $this->layout(),
        'conversation' => $conversation,
        'messages'     => $messages,
        'other'        => $other,
    ]);
}

    public function reply(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'body'      => $data['body'],
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        return redirect()->route('messages.show', $conversation);
    }

    /* ============================================================
     |  GUARD
     * ============================================================ */

    protected function authorizeParticipant(Conversation $conversation): void
    {
        $isParticipant = $conversation->participants()
            ->where('users.id', auth()->id())
            ->exists();

        abort_unless($isParticipant, 403, 'You are not a participant in this conversation.');
    }
}