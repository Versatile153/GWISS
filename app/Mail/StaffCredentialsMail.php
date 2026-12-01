<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StaffCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $plainPassword,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your GWISS Staff Portal Login Details',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.staff.credentials',
            with: [
                'user'          => $this->user,
                'plainPassword' => $this->plainPassword,
                'loginUrl'      => route('login'),
                'staffName'     => $this->user->staff?->full_name ?? $this->user->name,
            ],
        );
    }
}