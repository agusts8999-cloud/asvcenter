<?php

namespace App\Mail;

use App\Models\ReferenceNote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReferenceNoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ReferenceNote $referenceNote,
        public string $pdfBinary,
        public string $pdfFileName,
        public ?string $userMessage = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->referenceNote->title ?? __('references.email_subject', ['id' => $this->referenceNote->id]),
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.reference_note',
            with: [
                'note' => $this->referenceNote,
                'userMessage' => $this->userMessage,
            ],
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfBinary, $this->pdfFileName)
                ->withMime('application/pdf'),
        ];
    }
}
