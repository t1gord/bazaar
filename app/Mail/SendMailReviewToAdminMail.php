<?php

namespace App\Mail;

use App\Actions\ReviewShortcodeReplaceAction;
use App\Enums\NotificationTemplateAdminEnum;
use App\Models\MailTemplate;
use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMailReviewToAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(protected Review $review)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новый отзыв из формы на сайте ' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $title = MailTemplate::where('id', NotificationTemplateAdminEnum::REVIEW_ADMIN_MAIL_TEMPLATE->id())->first()->title;
        $text = MailTemplate::where('id', NotificationTemplateAdminEnum::REVIEW_ADMIN_MAIL_TEMPLATE->id())->first()->text;

        return new Content(
            view: 'mail.review.review_to_admin_mail',
            with: [
                'title' => ReviewShortcodeReplaceAction::handle($this->review, $title),
                'text' => ReviewShortcodeReplaceAction::handle($this->review, $text),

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
