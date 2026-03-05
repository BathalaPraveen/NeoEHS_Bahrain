<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
class ContractorActivationEmail extends Mailable implements ShouldQueue
{

    use Queueable,
        SerializesModels;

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
//     public function envelope(): Envelope
//     {
//         $subject = ($this->details['UpdateorCreate'] == 1)
//             ? 'Policy has been Assigned, details are as follows :
// '
//             : 'Assigned Policy has been Updated, details are as follows :';

//         return new Envelope(subject: $subject);
//     }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contractor.contractor_credentials_mail',
            with: ['details' => $this->details]
        );
    }
   
}

