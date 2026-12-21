<?php

namespace App\Mail\Document_Management;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Document waiting for Reviewer approval, sent to Reviewer role holders.
 */
class ManageDocumentReviewerEmail extends Mailable implements ShouldQueue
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
            subject: __('document.document_waiting_mail_subject', ['stage' => __('common.reviewer')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.document_management.manage_document.docrevieweremail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
