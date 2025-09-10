<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExamCodeNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $examCode;

    public function __construct($examCode)
    {
        $this->examCode = $examCode;
    }

    public function build()
    {
        return $this->subject('Your SSTAC Entrance Exam Code')
                    ->view('emails.exam-code')
                    ->with(['exam_code' => $this->examCode]);
    }
}
