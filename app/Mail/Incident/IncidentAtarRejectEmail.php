<?php

namespace App\Mail\Incident;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IncidentAtarRejectEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function envelope(): Envelope
    {
        $approvalType = (int) ($this->details['approval_type_id'] ?? 0);
        $subject = match ($approvalType) {
            7 => __('incident.atar_reviewer_rejected'),
            10 => __('incident.atar_verifier_rejected'),
            12 => __('incident.atar_approver_rejected'),
            default => __('incident.atar_ca_rejected'),
        };
        return new Envelope(
            subject: $subject . ' (' . ($this->details['atar_id'] ?? '') . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.incident.incidentatarrejectemail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
