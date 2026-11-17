<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DashboardEmailNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  array<string, mixed>  $emailData
     */
    public function __construct(
        public array $emailData
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $senderName = $this->emailData['sender_name'] ?? config('app.name', 'Nolascorent');
        $senderEmail = $this->emailData['sender_email'] ?? null;

        return new Envelope(
            from: new Address(config('mail.from.address', 'noreply@nolascorent.com'), $senderName),
            replyTo: $senderEmail ? [new Address($senderEmail, $senderName)] : [],
            subject: $this->emailData['subject'] ?? 'Notificación Importante — Nolascorent',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.dashboard_communication',
            with: [
                'recipientName' => $this->emailData['recipient_name'] ?? 'Estimado(a) Arrendatario(a)',
                'subjectLine' => $this->emailData['subject'] ?? '',
                'messageBody' => $this->emailData['message'] ?? '',
                'senderName' => $this->emailData['sender_name'] ?? 'Administración Nolascorent',
                'senderEmail' => $this->emailData['sender_email'] ?? '',
                'templateType' => $this->emailData['template_type'] ?? 'general',
                'companyName' => $this->emailData['company_name'] ?? 'Nolascorent',
            ],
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
