<?php

namespace App\Mail;

use App\Actions\ShortcodeReplaceAction;
use App\Enums\NotificationTemplateAdminEnum;
use App\Models\MailTemplate;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOrderStatusToAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;


    /**
     * @param Order $order
     */
    protected string $title;
    protected string $text;
    public function __construct(protected Order $order)
    {
        $mailTemplate = MailTemplate::where('id',
            NotificationTemplateAdminEnum::ORDER_ADMIN_MAIL_TEMPLATE->id())
            ->first();
        $this->title = $mailTemplate->title;
        $this->text = $mailTemplate->text;
    }

    /**
     * Get the message envelope.
     * @return Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ShortcodeReplaceAction::handle(
                order: $this->order,
                user: $this->order->user,
                content: $this->title),
        );
    }

    /**
     * Get the message content definition.
     * @return Content
     */
    public function content(): Content
    {
        $content = $this->title . " \n " . $this->text;

        return new Content(
            markdown: 'mail.order.order_status_mail',
            with: [
                'text' => ShortcodeReplaceAction::handle(
                    order: $this->order,
                    user: $this->order->user,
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
