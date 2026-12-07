<?php

namespace App\Mail;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ComplaintAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Complaint $complaint,
        public User $officer
    ) {
        if (! $this->complaint->relationLoaded('user')) {
            $this->complaint->load('user');
        }
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $rw = $this->complaint->rw ?: ($this->complaint->user?->assigned_rw ?? '-');

        return new Envelope(
            subject: "[SIDASH] Penugasan Pengangkutan Sampah RW {$rw} - Tiket #{$this->complaint->ticket_number}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $rw = $this->complaint->rw ?: ($this->complaint->user?->assigned_rw ?? '-');
        $rt = $this->complaint->rt ?? '-';

        return new Content(
            view: 'emails.complaint_assigned',
            with: [
                'complaint' => $this->complaint,
                'officer' => $this->officer,
                'rw' => $rw,
                'rt' => $rt,
                'citizenName' => $this->complaint->user?->name ?? 'Warga Desa',
                'citizenPhone' => $this->complaint->user?->phone ?? '-',
                'citizenEmail' => $this->complaint->user?->email ?? '-',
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
