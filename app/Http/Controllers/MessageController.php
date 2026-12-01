<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MessageController extends Controller
{
    private const MIMES = 'jpg,jpeg,png,pdf,doc,docx,xls,xlsx,ppt,pptx,txt';

    private function layout(): string
    {
        return config('messaging.layouts.' . auth()->user()->messagingRole(), config('messaging.default_layout', 'layouts.dashboard'));
    }

    /**
     * Audience => roles it covers (null = everyone you are allowed to message).
     * Adjust role names to match your users table / messagingRole() values.
     * Put this in config/messaging.php as 'groups' if you prefer.
     */
    private function groups(): array
    {
        return config('messaging.groups', [
            'all'      => ['label' => 'All users',    'roles' => null],
            'staff'    => ['label' => 'All staff',    'roles' => ['staff']],
            'admins'   => ['label' => 'All admins',   'roles' => ['admin', 'super_admin']],
            'students' => ['label' => 'All students', 'roles' => ['student']],
            'parents'  => ['label' => 'All parents',  'roles' => ['parent']],
        ]);
    }

    /** Who may use the broadcast options (everyone can still pick specific people). */
    private function canBroadcast(User $me): bool
    {
        return $me->isAdmin()
            || in_array($me->messagingRole(), config('messaging.broadcast_roles', ['admin', 'super_admin']), true);
    }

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

    public function create(Request $request)
    {
        $me = auth()->user();

        $selected = $request->filled('to')
            ? $me->allowedRecipients()->with(['staff', 'student'])->find($request->integer('to'))
            : null;

        return view('messages.create', [
            'layout'      => $this->layout(),
            'selected'    => $selected,
            'groups'      => $this->canBroadcast($me) ? $this->groups() : [],
        ]);
    }

    /** Powers the dropdown. Empty q returns the first page so it can open on focus. */
    public function recipients(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = auth()->user()->allowedRecipients()
            ->with(['staff', 'student'])
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->whereKeyNot(auth()->id())
            ->orderBy('name')
            ->limit(25)
            ->get();

        return response()->json($users->map(fn (User $u) => [
            'id'    => $u->id,
            'name'  => $u->name,
            'label' => $u->messagingLabel(),
        ]));
    }

    public function store(Request $request)
    {
        $me = auth()->user();
        $groups = $this->groups();

        $data = $request->validate([
            'audience'        => ['required', Rule::in(array_merge(['selected'], array_keys($groups)))],
            'recipient_ids'   => ['required_if:audience,selected', 'array', 'max:200'],
            'recipient_ids.*' => ['integer'],
            'subject'         => ['nullable', 'string', 'max:150'],
            'body'            => ['required', 'string', 'max:5000'],
            'attachment'      => ['nullable', 'file', 'max:' . config('messaging.max_attachment_kb'), 'mimes:' . self::MIMES],
        ]);

        if ($data['audience'] !== 'selected') {
            abort_unless($this->canBroadcast($me), 403);
        }

        // Every path goes through allowedRecipients() so the role permission matrix is always enforced.
        if ($data['audience'] === 'selected') {
            $ids = array_values(array_unique($data['recipient_ids']));
            $recipients = $me->allowedRecipients()->whereKey($ids)->get();
            abort_if($recipients->count() !== count($ids), 403, 'One or more recipients are not allowed.');
        } else {
            $roles = $groups[$data['audience']]['roles'];
            $recipients = ($roles ? $me->allowedRecipients($roles) : $me->allowedRecipients())->get();
        }

        $recipients = $recipients->where('id', '!=', $me->id)->values();

        if ($recipients->isEmpty()) {
            return back()->withInput()->withErrors(['recipient_ids' => 'No recipients found for that selection.']);
        }

        $max = config('messaging.max_broadcast', 500);
        if ($recipients->count() > $max) {
            return back()->withInput()->withErrors(['recipient_ids' => "Too many recipients (max {$max})."]);
        }

        // Store the attachment once and share it across all messages.
        [$path, $name] = $this->storeAttachment($request);

        $last = null;
        DB::transaction(function () use ($recipients, $me, $data, $request, $path, $name, &$last) {
            foreach ($recipients as $to) {
                // Each recipient gets their own private 1:1 thread.
                $conversation = Conversation::between($me->id, $to->id);
                if (! $conversation) {
                    $conversation = Conversation::create(['subject' => $data['subject'] ?? null]);
                    $conversation->participants()->attach([$me->id, $to->id]);
                }
                $this->addMessage($conversation, $me, $request->input('body'), $path, $name);
                $last = $conversation;
            }
        });

        if ($recipients->count() === 1) {
            return redirect()->route('messages.show', $last)->with('status', 'Message sent.');
        }

        return redirect()->route('messages.index')
            ->with('status', "Message sent to {$recipients->count()} people.");
    }

    public function show(Conversation $conversation)
    {
        $me = auth()->user();
        $this->authorizeParticipant($conversation, $me);

        $conversation->load('participants.staff', 'participants.student');
        $conversation->participants()->updateExistingPivot($me->id, ['last_read_at' => now()]);

        $messages = $conversation->messages()->with('sender')
            ->latest()->take(150)->get()->reverse()->values();

        return view('messages.show', [
            'layout'       => $this->layout(),
            'conversation' => $conversation,
            'other'        => $conversation->otherParticipant($me),
            'messages'     => $messages,
        ]);
    }

    public function reply(Request $request, Conversation $conversation)
    {
        $me = auth()->user();
        $this->authorizeParticipant($conversation, $me);

        $request->validate([
            'body'       => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:' . config('messaging.max_attachment_kb'), 'mimes:' . self::MIMES],
        ]);

        [$path, $name] = $this->storeAttachment($request);
        $this->addMessage($conversation, $me, $request->input('body'), $path, $name);

        return redirect()->route('messages.show', $conversation);
    }

    private function authorizeParticipant(Conversation $conversation, User $me): void
    {
        abort_unless(
            $conversation->participants()->where('users.id', $me->id)->exists(),
            403
        );
    }

    private function storeAttachment(Request $request): array
    {
        if (! $request->hasFile('attachment')) {
            return [null, null];
        }
        $file = $request->file('attachment');

        return [$file->store('messages', 'public'), $file->getClientOriginalName()];
    }

    private function addMessage(Conversation $conversation, User $me, string $body, ?string $path, ?string $name): Message
    {
        return DB::transaction(function () use ($conversation, $me, $body, $path, $name) {
            $message = $conversation->messages()->create([
                'sender_id'       => $me->id,
                'body'            => $body,
                'attachment_path' => $path,
                'attachment_name' => $name,
            ]);

            $conversation->update(['last_message_at' => $message->created_at]);
            $conversation->participants()->updateExistingPivot($me->id, ['last_read_at' => now()]);

            return $message;
        });
    }
}