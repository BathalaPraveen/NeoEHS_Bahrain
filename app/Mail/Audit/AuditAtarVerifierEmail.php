<?php

namespace App\Mail\Audit;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Audit ATAR waiting for Verifier approval, sent to the Verifier role holders.
 */
class AuditAtarVerifierEmail extends Mailable implements ShouldQueue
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
            subject: __('audit.stage_waiting_mail_msg', ['record' => __('audit.record_atar'), 'stage' => __('common.verifier')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.audit.auditatarverifieremail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
