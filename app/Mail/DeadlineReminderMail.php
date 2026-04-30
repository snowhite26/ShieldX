<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DeadlineReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $employeeName,
        public array  $overdueModules  // [['title' => ..., 'deadline' => ...]]
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[ShieldX] Modules en retard — action requise');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.deadline-reminder');
    }
}
