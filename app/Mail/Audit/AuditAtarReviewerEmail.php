<?php

namespace App\Mail\Audit;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Audit ATAR waiting for Reviewer approval, sent to the Reviewer role holders.
 */
class AuditAtarReviewerEmail extends Mailable implements ShouldQueue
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
            subject: __('audit.stage_waiting_mail_msg', ['record' => __('audit.record_atar'), 'stage' => __('common.reviewer')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.audit.auditatarrevieweremail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
