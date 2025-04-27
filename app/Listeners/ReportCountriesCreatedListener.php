<?php

namespace App\Listeners;

use App\Events\ReportCountriesCreated;
use App\Mail\ExportCountryMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Mail;

class ReportCountriesCreatedListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ReportCountriesCreated $event): void
    {
        Mail::to($event->user->email)->send(new ExportCountryMail($event->user, $event->file));
    }
}
