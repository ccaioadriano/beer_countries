<?php

namespace App\Jobs;

use App\Mail\ExportCountryMail;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Mail;

class SendEmailNotification implements ShouldQueue
{
    use Queueable;

    protected $user;
    protected $file;

    /**
     * Create a new job instance.
     */
    public function __construct(Authenticatable $user, string $file)
    {
        $this->email = $user;
        $this->file = $file;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::info('Sending email notification', [
            'user' => $this->user,
            'file' => $this->file,
        ]);
        Mail::to($this->user->email)->send(new ExportCountryMail($this->user));
    }
}
