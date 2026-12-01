<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $q      = trim((string) $request->query('q'));
        $dept   = $request->query('department');
        $status = $request->query('status'); // unread | read | null

        $messages = ContactMessage::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%")
                      ->orWhere('subject', 'like', "%{$q}%")
                      ->orWhere('message', 'like', "%{$q}%");
                });
            })
            ->when(array_key_exists((string) $dept, ContactMessage::DEPARTMENTS),
                fn ($query) => $query->where('department', $dept))
            ->when($status === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($status === 'read',   fn ($query) => $query->where('is_read', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contact.index', [
            'messages'    => $messages,
            'departments' => ContactMessage::DEPARTMENTS,
            'total'       => ContactMessage::count(),
            'unreadCount' => ContactMessage::unread()->count(),
            'filters'     => compact('q', 'dept', 'status'),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        // Opening a message marks it as read
        if (! $contactMessage->is_read) {
            $contactMessage->update(['is_read' => true, 'read_at' => now()]);
        }

        return view('admin.contact.show', ['message' => $contactMessage]);
    }

    public function toggleRead(ContactMessage $contactMessage): RedirectResponse
    {
        $nowRead = ! $contactMessage->is_read;

        $contactMessage->update([
            'is_read' => $nowRead,
            'read_at' => $nowRead ? now() : null,
        ]);

        return back()->with('success', $nowRead ? 'Marked as read.' : 'Marked as unread.');
    }

    public function markAllRead(): RedirectResponse
    {
        ContactMessage::unread()->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'All messages marked as read.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Message deleted.');
    }
}