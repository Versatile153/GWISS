<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $ip;
    public $time;

    public function __construct(User $user, string $ip)
    {
        $this->user = $user;
        $this->ip   = $ip;
        $this->time = now()->format('F j, Y \a\t g:i A');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Sign-In to Your GWISS Account',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.auth.login-alert',
            with: [
                'name' => $this->user->name,
                'time' => $this->time,
                'ip'   => $this->ip,
            ],
        );
    }
}