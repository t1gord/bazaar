<?php

namespace App\Mail;

use App\Models\UserNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendNewsAllUsersToMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     * @param UserNotification $userNotification
     */
    public function __construct(public UserNotification $userNotification)
    {
        //
    }

    /**
     * Get the message envelope.
     * @return Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новости сайта',
        );
    }

    /**
     * Get the message content definition.
     * @return Content
     */
    public function content(): Content
    {

        $userNotification = UserNotification::query()
            ->where('for_all', true)
            ->latest()
            ->first();

        return new Content(
            view: 'mail.news.news_all_users_mail',
            with: [
                'title' => $userNotification->value?->title,
                'text' => $userNotification->value?->text,
            ]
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
