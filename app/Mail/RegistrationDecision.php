<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells a resident their registration was approved (with their Resident ID) or not approved (with the reason).
 * Queued, so the official's Approve / Reject click never waits on the mail server.
 */
class RegistrationDecision extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public bool $approved,
        public ?string $residentNo = null,
        public ?string $reason = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->approved ? 'Your Tugon account is approved' : 'Your Tugon registration was not approved',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.registration-decision');
    }
}
