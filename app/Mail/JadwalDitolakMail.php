<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Daftardonor;

class JadwalDitolakMail extends Mailable
{
    use Queueable, SerializesModels;
    public $pendaftar;
    public $alasan;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($pendaftar, $alasan)
    {
        $this->pendaftar = $pendaftar;
        $this->alasan = $alasan;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Pemberitahuan Penolakan Donor Darah',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'Mails.tolak-email',
            with: [
            'nama' => $this->pendaftar->nama,
            'alasan' => $this->alasan,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
