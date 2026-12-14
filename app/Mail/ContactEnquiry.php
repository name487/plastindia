<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactEnquiry extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $data,
        public array $selectedProducts
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Contact Enquiry from ' . $this->data['name'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-enquiry',
            with: [
                'data'             => $this->data,
                'selectedProducts' => $this->selectedProducts,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
