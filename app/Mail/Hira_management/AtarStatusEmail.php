<?php

namespace App\Mail\Hira_management;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AtarStatusEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected array $details;
    protected string $subjectLine;
    protected string $statusText;   // Closed / Irrelevant
    protected string $notifText;

    public function __construct(array $details, string $statusText, string $notifText)
    {
        $this->details = $details;
        $this->statusText = $statusText;
        $this->notifText = $notifText;

        $this->subjectLine = "ATAR {$statusText} - Details";
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'admin.hira_management.email.atarStatusEmail',
            with: [
                'details' => $this->details,
                'statusText' => $this->statusText,
                'notifText' => $this->notifText,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
