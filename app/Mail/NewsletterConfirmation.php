<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function build()
    {
        return $this->subject('Newsletter Subscription Confirmation')
                    ->view('emails.newsletter-confirmation');
    }
}
