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
    protected string $title;
    protected string $text;

    public function __construct(protected string $newPassword)
    {
        $mailTemplate = MailTemplate::where('id',
            NotificationTemplateAdminEnum::RESTORE_PASSWORD_MAIL_TEMPLATE->id())
            ->first();
        $this->title = $mailTemplate->title;
        $this->text = $mailTemplate->text;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ShortcodeReplaceAction::handle(content: $this->title),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $content = $this->title . " \n " . $this->text;
        return new Content(
            view: 'mail.registration.user_restore_password',
            with: [
                'text' => ShortcodeReplaceAction::handle(
                    password: $this->newPassword,
                    content: $content),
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
