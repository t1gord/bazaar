<?php

namespace App\Mail;

use App\Actions\NewUserShortcodeReplaceAction;
use App\Enums\NotificationPatternAdminEnum;
use App\Models\MailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendNewUserPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var
     */
    protected $password;

    public function __construct($password)
    {
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Данные нового пользователя',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $title = MailTemplate::where('id', NotificationPatternAdminEnum::NEW_USER_PATTERN->id())->first()->title;
        $text = MailTemplate::where('id', NotificationPatternAdminEnum::NEW_USER_PATTERN->id())->first()->text;
        return new Content(
            view: 'mail.registration.user_registration',
            with: [
                'title' => NewUserShortcodeReplaceAction::handle($this->password, $title),
                'text' => NewUserShortcodeReplaceAction::handle($this->password, $text),
            ],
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
