<?php

namespace App\Mail\Incident;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CriticalIncidentReviewResultEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function envelope(): Envelope
    {
        $subjectPrefix = ($this->details['reviewer_status'] ?? 1) == 1
            ? __('incident.critical_incident_approved_by_reviewer')
            : __('incident.critical_incident_rejected_by_reviewer');
        return new Envelope(
            subject: $subjectPrefix . ' (' . ($this->details['incident_notify_id'] ?? '') . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.incident.criticalincidentreviewresult',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
