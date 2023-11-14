<?php

namespace App\Mail;

use App\Actions\ShortcodeReplaceAction;
use App\Enums\NotificationTemplateAdminEnum;
use App\Models\MailTemplate;
use Illuminate\Bus\Queueable;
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

    public function __construct(protected string $password)
    {
        //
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
        $title = MailTemplate::where('id', NotificationTemplateAdminEnum::NEW_USER_MAIL_TEMPLATE->id())->first()->title;
        $text = MailTemplate::where('id', NotificationTemplateAdminEnum::NEW_USER_MAIL_TEMPLATE->id())->first()->text;
        return new Content(
            view: 'mail.registration.user_registration',
            with: [
                'title' => ShortcodeReplaceAction::handle(null, null, $this->password, $title),
                'text' => ShortcodeReplaceAction::handle(null, null, $this->password, $text),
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
