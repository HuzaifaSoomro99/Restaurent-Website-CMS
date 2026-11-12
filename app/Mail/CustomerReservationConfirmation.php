<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CustomerReservationConfirmation extends Mailable implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Reservation $reservation
    ) {
        $this->afterCommit = true;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Reservation Request'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer-reservation'
        );
    }
}