<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExpiredMaterialsNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $expiredMaterials;
    public $expiringSoonMaterials;
    public $user;

    /**
     * Create a new message instance.
     */
    public function __construct($expiredMaterials, $expiringSoonMaterials, $user)
    {
        $this->expiredMaterials = $expiredMaterials;
        $this->expiringSoonMaterials = $expiringSoonMaterials;
        $this->user = $user;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Notifikasi Bahan Kimia Expired - ' . now()->format('d M Y'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.expired-materials',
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
