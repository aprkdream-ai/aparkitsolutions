<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactSubmitted extends Mailable
{
    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->data['email'], $this->data['name'])],
            subject: (['project_brief' => 'New project brief from ', 'server_enquiry' => 'New server enquiry from '][$this->data['form'] ?? ''] ?? 'New enquiry from ').$this->data['name'].' — '.config('site.name'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact', text: 'mail.contact-text');
    }

    public function attachments(): array
    {
        return array_map(
            fn (array $a) => Attachment::fromStorageDisk('local', $a['path'])->as($a['name']),
            $this->data['attachments'] ?? []
        );
    }
}
