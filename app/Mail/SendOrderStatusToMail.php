<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\UserNotification;
use App\Models\UserNotificationText;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOrderStatusToMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public function __construct(public Order $order,)
    {

    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Статус заказа',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $orderStatusName = OrderStatus::query()->where('id', $this->order->status_id)->first();
        $userNotification = UserNotification::query()
            ->where('user_id', $this->order->user_id)->first();

        if ($userNotification) {
            $textId = $userNotification->text_id;
            $text = UserNotificationText::find($textId);
        }

        return new Content(
            view: 'admin.mail.order_status_mail', with: [

            'text' => $text->text,
            'status' => $orderStatusName->name,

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
