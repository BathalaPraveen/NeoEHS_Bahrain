<?php

namespace App\Mail\Machinary_Management;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScheApprovalEmail extends Mailable implements ShouldQueue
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
    $isApproved = ($this->details['approve'] ?? '') === 'Approve'
        || strtolower((string) ($this->details['approve'] ?? '')) === MACH_SCHE_ACTION['APPROVE'];
    $subject = $isApproved
        ? __('machinery.schedule_approved_closed_email_subject')
        : __('machinery.schedule_rejected_email_subject');

    return new Envelope(subject: $subject);
}



    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.machinary_management.scheapprovalemail',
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