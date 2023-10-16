<?php

namespace App\Mail;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\UserNotificationText;
use Faker\Provider\ar_EG\Text;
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
        $userName = User::where('id', $this->order->user_id)->first();

        $orderStatusName = OrderStatus::query()->where('id', $this->order->status_id)->first();

        $userNotification = UserNotification::query()
            ->where('user_id', $this->order->user_id)
            ->first();

        $orderItems = $this->order->where('user_id', $this->order->user_id)->get()
            ->each(function ($item) {
                $item->productName = $item->products()->first()->name;
            })
            ->each(function ($item) {
                $item->quantity = $item->carts->where('ordered', true)->first()->quantity;
            });


        if ($userNotification) {
            $textId = $userNotification->text_id;
            $text = UserNotificationText::find($textId);
        }

        return new Content(
            view: 'admin.mail.order_status_mail', with: [

            'userName' => $userName->name,
            'text' => $text->text,
            'status' => $orderStatusName->name,
            'orderItems' => $orderItems,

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
