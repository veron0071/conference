<?php

namespace App\Mail;

use App\Models\Registration;
use App\Models\ConferenceSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentVerifiedMail extends Mailable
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
            subject: '✅ Pembayaran Terverifikasi & Konfirmasi Peserta ICSET 2027 [' . $this->registration->reg_number . ']',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-verified',
        );
    }
}
