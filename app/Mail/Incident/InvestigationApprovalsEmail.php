<?php

namespace App\Mail\Incident;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvestigationApprovalsEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $details;
    /**
     * Create a new message instance.
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match ($this->details['approval_stage']) {
            'reviewer_approval' => 'Investigation has been Approved by Reviewer, details are as follows :',
            'reviewer_reject' => 'Investigation has been Rejected by Reviewer, details are as follows :',
            'verifier_approval' => 'Investigation has been Approved by Verifier, details are as follows :',
            'verifier_reject'   => 'Investigation has been Rejected by Verifier, details are as follows :',
            'approver_approval' => 'Investigation has been Approved by Approver, details are as follows :',
            'approver_reject'   => 'Investigation has been Rejected by Approver, details are as follows :',
            default => 'Investigation Update Notification',
        };

        return new Envelope(subject: $subject);
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.incident.investigationuapprovalsemail',
            with: ['details' => $this->details]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
