<?php

namespace App\Mail;

use App\Actions\OrderShortcodeReplaceAction;
use App\Enums\NotificationPatternAdminEnum;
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
    public function __construct(protected Order $order)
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
            subject: 'Новый заказ на сайте' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     * @return Content
     */
    public function content(): Content
    {
        $title = MailTemplate::where('id', NotificationPatternAdminEnum::ORDER_PATTERN->id())->first()->title;
        $text = MailTemplate::where('id', NotificationPatternAdminEnum::ORDER_PATTERN->id())->first()->text;
        return new Content(
            markdown: 'mail.order.order_status_mail',
            with: [
                'title' => OrderShortcodeReplaceAction::handle($this->order, $this->order->user, $title),
                'text' => OrderShortcodeReplaceAction::handle($this->order, $this->order->user, $text),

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
