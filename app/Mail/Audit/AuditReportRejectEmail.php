<?php

namespace App\Mail\Audit;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Audit Report rejected at a stage, sent to the previous stage (the auditors and auditees for a Reviewer rejection).
 */
class AuditReportRejectEmail extends Mailable implements ShouldQueue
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
            subject: __('audit.stage_rejected_mail_msg', ['record' => __('audit.record_audit_report'), 'stage' => $this->details['stage_label'] ?? '']),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.audit.auditreportrejectemail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
