<?php

namespace App\Mail\Machinary_Management;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Machinery schedule waiting for Verifier approval, sent to Verifier role holders.
 */
class ScheduleVerifierEmail extends Mailable implements ShouldQueue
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
            subject: __('machinery.schedule_waiting_mail_subject', ['stage' => __('common.verifier')]),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.machinary_management.scheduleverifieremail',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
