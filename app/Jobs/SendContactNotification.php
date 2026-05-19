<?php

namespace App\Jobs;

use App\Mail\NewContactCreated;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendContactNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $contact;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    public function handle()
    {
        $admin = env('ADMIN_EMAIL', config('mail.from.address'));
        if (! $admin) {
            return;
        }

        Mail::to($admin)->send(new NewContactCreated($this->contact));
    }
}
