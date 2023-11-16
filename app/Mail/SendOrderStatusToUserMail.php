<?php

namespace App\Mail;

use App\Actions\ShortcodeReplaceAction;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOrderStatusToUserMail extends Mailable implements ShouldQueue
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
            subject: 'Статус заказа на сайте' . config('app.name'),
        );
    }

    /**
     * Get the message content definition.
     * @return Content
     */
    public function content(): Content
    {
        \Log::debug($this->order->status);

        return new Content(
            view: 'mail.order.order_status_mail',
            with: [
                'text' => ShortcodeReplaceAction::handle(order: $this->order, user: $this->order->user,
                    content: $this->order->status->mailText->title . " \n " . $this->order->status->mailText->text),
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
