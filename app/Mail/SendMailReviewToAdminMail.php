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
    protected string $title;
    protected string $text;
    public function __construct(protected Review $review)
    {
        $mailTemplate = MailTemplate::where('id',
            NotificationTemplateAdminEnum::REVIEW_ADMIN_MAIL_TEMPLATE->id())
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
            subject: ReviewShortcodeReplaceAction::handle(
                content: $this->title)
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $content = $this->title . " \n" . $this->text;

        return new Content(
            view: 'mail.review.review_to_admin_mail',
            with: [
                'text' => ReviewShortcodeReplaceAction::handle(
                    review: $this->review,
                    content: $content),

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
