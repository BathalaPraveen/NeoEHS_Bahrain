<?php

namespace App\Mail\PTW\Hira;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\PTW\Masters\PTW_HIRA_Model;

class HiraEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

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
      $subject = ($this->details['hira_status'] == 1)
            ? 'New Hira has been Submitted, details are as follows :
'
            : 'New Hira Permit has been Submitted, details are as follows :';

        return new Envelope(subject: $subject);
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

         return new Content(
            view: 'emails.ptw.master.hiraemail',
            with: ['details' => $this->details]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
