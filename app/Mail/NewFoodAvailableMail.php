<?php

namespace App\Mail;

use App\Models\tbl_food;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewFoodAvailableMail extends Mailable
{
    use Queueable, SerializesModels;

    public $food;

    /**
     * Create a new message instance.
     */
    public function __construct(tbl_food $food)
    {
        $this->food = $food;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Food Available on Surplus+',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.new-food-available',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}