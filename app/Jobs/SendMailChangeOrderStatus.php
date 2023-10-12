<?php

namespace App\Jobs;

use App\Mail\SendOrderStatusToMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;

class SendMailChangeOrderStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $order;
    public function __construct($order)
    {
        $this->order=$order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to(User::find($this->order->user_id)->email)->send(new SendOrderStatusToMail($this->order));
    }
}
