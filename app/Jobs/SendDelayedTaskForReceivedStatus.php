<?php

namespace App\Jobs;

use App\Helpers\Notification\ChangeOrderStatus;
use App\Mail\SendOrderStatusToUserMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;
class SendDelayedTaskForReceivedStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected Order $order)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ChangeOrderStatus::createNotification($this->order);
        Mail::to(User::find($this->order->user_id)->email )
            ->send(new SendOrderStatusToUserMail($this->order));
    }
}
