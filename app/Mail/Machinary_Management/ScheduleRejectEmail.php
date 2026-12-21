<?php

namespace App\Mail\Machinary_Management;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Machinery schedule rejected at a stage, sent to the previous stage (or assigned Engineer for Reviewer reject).
 */
class ScheduleRejectEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('machinery.schedule_rejected_mail_subject', ['stage' => $this->details['stage_label'] ?? '']),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.machinary_management.schedulerejectemail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
