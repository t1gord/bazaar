<?php

namespace App\Mail;

use App\Actions\ShortcodeReplaceAction;
use App\Enums\NotificationTemplateAdminEnum;
use App\Models\MailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendUserRestoredPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public function __construct(protected string $newPassword)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Запрос на восстановление пароля',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $title = MailTemplate::where('id', NotificationTemplateAdminEnum::RESTORE_PASSWORD_MAIL_TEMPLATE->id())->first()->title;
        $text = MailTemplate::where('id', NotificationTemplateAdminEnum::RESTORE_PASSWORD_MAIL_TEMPLATE->id())->first()->text;
        return new Content(
            view: 'mail.registration.user_restore_password',
            with: [
                'title' => ShortcodeReplaceAction::handle(null, null, $this->newPassword, $title),
                'text' => ShortcodeReplaceAction::handle(null, null, $this->newPassword, $text),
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
