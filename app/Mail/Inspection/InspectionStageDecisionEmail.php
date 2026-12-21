<?php

namespace App\Mail\Inspection;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Reviewer / Verifier / Approver decision (rejection, or final approval of the main inspection)
 * sent to the employees the record returns to.
 */
class InspectionStageDecisionEmail extends Mailable implements ShouldQueue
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
            subject: $this->details['subject'] ?? __('safety_inspection_management.inspection_details'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.inspection.monthly.inspectionstagedecisionemail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
