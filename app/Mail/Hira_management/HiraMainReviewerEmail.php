<?php

namespace App\Mail\Hira_management;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HiraMainReviewerEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function envelope(): Envelope
    {
        $subject = ($this->details['hirarc_flow_status'] == 6)
            ? __('hira.main_reviewer_mail_app')
            : __('hira.main_reviewer_mail_rej');

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'admin.hira_management.email.hiraMainReviewer',
            with: ['details' => $this->details]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
