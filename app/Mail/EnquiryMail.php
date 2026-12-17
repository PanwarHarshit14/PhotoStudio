<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;
    public $email;
    public $phone;
    public $messages;
    public $serviceType;
    public $companyName;
    public $shootDate;

    /**
     * Create a new message instance.
     */
    public function __construct(
        $name,
        $email,
        $phone,
        $messages,
        $serviceType = null,
        $companyName = null,
        $shootDate = null
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->messages = $messages;
        $this->serviceType = $serviceType;
        $this->companyName = $companyName;
        $this->shootDate = $shootDate;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->serviceType
                ? 'New Shoot Enquiry — ' . $this->serviceType
                : 'Enquiry Message',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.enquiry',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
