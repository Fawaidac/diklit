<?php

namespace App\Mail;

use App\Support\RegistrationStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $moduleName,
        public string $registrationCode,
        public string $applicantName,
        public string $status,
        public ?string $statusNote = null,
    ) {
    }

    public function envelope(): Envelope
    {
        $subjectStatus = $this->status === RegistrationStatus::TERVERIFIKASI
            ? 'Terverifikasi'
            : ($this->status === RegistrationStatus::DITOLAK ? 'Ditolak' : $this->status);

        return new Envelope(
            subject: "[Bidang Diklit RSD dr. Soebandi] Status Pendaftaran {$this->moduleName}: {$subjectStatus} ({$this->registrationCode})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-status',
        );
    }
}
