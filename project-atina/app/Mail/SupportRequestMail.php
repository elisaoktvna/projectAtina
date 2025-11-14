<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address; // <-- Import ini
use Illuminate\Queue\SerializesModels;
use App\Models\User; // <-- Import model User

class SupportRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $pesan;
    public $subjek;

    /**
     * Create a new message instance.
     */
    // (DIUBAH) Kita akan terima data dari Controller
    public function __construct(User $user, $subjek, $pesan)
    {
        $this->user = $user;
        $this->subjek = $subjek;
        $this->pesan = $pesan;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // (DIUBAH) Atur amplop email
        return new Envelope(
            // GANTI INI: dengan email support perusahaanmu (penerima)
            to: 'inspector@inspector.atina.co.id',

            // Ini penting: agar kamu bisa "Reply" langsung ke user
            replyTo: [
                new Address($this->user->email, $this->user->nama)
            ],
            subject: $this->subjek // Subjek dari form
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // (DIUBAH) Tentukan file view untuk isi email
        return new Content(
            view: 'inspektur.setting.emails.support_request', // Kita akan buat file ini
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
