<?php

namespace App\Mail;

use App\Models\ContactUsMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactUsMessageSent extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public ContactUsMessage $enquiry
    ) {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: config('site.email'),
            replyTo: $this->enquiry->email === null ? [] : [new Address($this->enquiry->email)],
            subject: 'Jauns pieteikums no mājaslapas'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-us-message-sent',
            with: [
                'fields' => array_filter([
                    'Mājaslapa' => $this->enquiry->website,
                    'E-pasts' => $this->enquiry->email,
                    'Tālrunis' => $this->enquiry->phone,
                    'Ziņa' => $this->enquiry->question,
                ]),
            ],
        );
    }
}
