<?php

namespace App\Mail;

use App\Models\Registration;
use App\Models\ConferenceSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConferenceMeetingLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public Registration $registration;
    public array $meetingData;
    public array $conference;

    public function __construct(Registration $registration, array $meetingData)
    {
        $this->registration = $registration->load('track');
        $this->meetingData = $meetingData;
        $this->conference = ConferenceSetting::getAllAsArray();
    }

    public function envelope(): Envelope
    {
        $subject = $this->meetingData['subject'] ?? 'Link & Panduan Virtual Conference ICSET 2027';
        return new Envelope(
            subject: '🌐 [ICSET 2027] ' . $subject . ' - ' . $this->registration->full_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.conference-meeting-link',
        );
    }
}
