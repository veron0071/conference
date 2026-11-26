<?php

namespace App\Mail;

use App\Models\Registration;
use App\Models\ConferenceSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Registration $registration;
    public array $conference;

    public function __construct(Registration $registration)
    {
        $this->registration = $registration->load('track');
        $this->conference = ConferenceSetting::getAllAsArray();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Konfirmasi Pendaftaran ICSET 2027 [' . $this->registration->reg_number . '] - ' . $this->registration->full_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-submitted',
        );
    }
}
