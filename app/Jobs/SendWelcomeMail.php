<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\WelcomeNotifaction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendWelcomeMail implements ShouldQueue
{
    use Queueable;  
    public User $user;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->user->notify(new WelcomeNotifaction());  
    }
}
