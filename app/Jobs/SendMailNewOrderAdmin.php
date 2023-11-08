<?php

namespace App\Jobs;

use App\Mail\SendOrderStatusToAdminMail;
use App\Mail\SendOrderStatusToUserMail;
use App\Models\MoonshineUser;
use App\Models\Order;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;

class SendMailNewOrderAdmin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Order $order)
    {
//
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $admins = MoonshineUser::where('moonshine_user_role_id', 1)->get();
        foreach ($admins as $admin) {
            Mail::to($admin->email)
                ->send(new SendOrderStatusToAdminMail($this->order));
        }

    }
}
