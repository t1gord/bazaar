<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserNotification;
use App\Models\UserNotificationText;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendNewsAllUsersToMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public UserNotification $userNotification)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новости сайта',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        $userNotification = UserNotification::query()
            ->where('for_all', true)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($userNotification) {
            $textId = $userNotification->text_id;
            $text = UserNotificationText::find($textId);
        }

        return new Content(
            view: 'admin.mail.news_all_users_mail',
            with: [
                'title' => $text->title,
                'text'=> $text->text,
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
