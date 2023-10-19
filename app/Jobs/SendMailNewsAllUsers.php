<?php

namespace App\Jobs;

use App\Mail\SendNewsAllUsersToMail;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;

class SendMailNewsAllUsers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected UserNotification $userNotification;
    protected User $user;

    public function __construct(UserNotification $userNotification, User $user)
    {
        $this->userNotification = $userNotification;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        Mail::to($this->user->email)->send(new SendNewsAllUsersToMail($this->userNotification));

    }
}
