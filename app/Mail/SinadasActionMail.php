<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SinadasActionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $recipientName,
        public string $title,
        public string $categoryLabel,
        public string $summary,
        public array $details = [],
        public string $actionUrl = '',
        public string $actionLabel = 'Buka SINADAS',
        public string $priority = 'normal',
        public ?string $mailSubject = null,
        public string $viewName = 'emails.sinadas-action',
        public string $textViewName = 'emails.sinadas-action-text',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->mailSubject ?: '[SINADAS] '.$this->title);
    }

    public function content(): Content
    {
        return new Content(
            view: $this->viewName,
            text: $this->textViewName,
            with: [
                'recipientName' => $this->recipientName,
                'title' => $this->title,
                'categoryLabel' => $this->categoryLabel,
                'summary' => $this->summary,
                'details' => $this->details,
                'actionUrl' => $this->actionUrl,
                'actionLabel' => $this->actionLabel,
                'priority' => $this->priority,
            ],
        );
    }
}
