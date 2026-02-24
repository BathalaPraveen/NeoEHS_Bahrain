<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class observationEPCApproval extends Mailable implements ShouldQueue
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
    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: ('EPC E&S Manager has been "Approved" the action item and "Waiting for HSE Manager Approval" and the Observation details are as follows:'),
    //      );
    //      subject: ('EPC E&S Manager has been "Rejected" the action item :'),
    //     );


    // }






    public function envelope(): Envelope
    {
        $subject = ($this->details['obs_app_status'] == 9)
            ? 'EPC E&S Manager has been "Approved" the action item and "Waiting for HSE Manager Approval" and the Observation details are as follows:'
            : 'EPC E&S Manager has been "Rejected" the action item :';

        return new Envelope(subject: $subject);
    }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'admin.observation.email.observationEPCApproval',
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
