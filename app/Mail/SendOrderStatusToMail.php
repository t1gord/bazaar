<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Product;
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
    protected Order $order;

    /**
     * @param Order $order
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the message envelope.
     * @return Envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Статус заказа',
        );
    }

    /**
     * Get the message content definition.
     * @return Content
     */
    public function content(): Content
    {
        $products = collect();

        $products = $products->merge($this->order->products()
            ->map(fn(Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'product_price' => $product->base_price,
                'quantity' => $this->order
                    ->carts
                    ->where('product_id', $product->id)
                    ->first()
                    ->quantity,
            ]
            )
        );

        return new Content(
            view: 'mail.orders.order_status_mail',
            with: [
                'userName' => $this->order->user->name,
                'text' => $this->order->status->notificationText->text,
                'products' => $products,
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
