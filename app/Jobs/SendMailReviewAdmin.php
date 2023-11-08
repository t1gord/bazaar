<?php

namespace App\Jobs;

use App\Mail\SendMailReviewToAdminMail;
use App\Models\MoonshineUser;
use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Mail;

class SendMailReviewAdmin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected Review $review;
    public function __construct(Review $review)
    {
        $this->review = $review;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $admins = MoonshineUser::where('moonshine_user_role_id', 1)->get();
        foreach ($admins as $admin) {
            Mail::to($admin->email)
                ->send(new SendMailReviewToAdminMail($this->review));
        }    }
}
