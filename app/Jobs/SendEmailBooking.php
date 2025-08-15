<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Admin;
use App\Models\Booking;
use App\Mail\MailBooking;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use App\Mail\MailAgenRegistration;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendEmailBooking implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    private $param_mail;
    private $user_id;
    private $status;

    public function __construct($param_mail, $user_id, $status = null)
    {
        $this->param_mail = $param_mail;
        $this->user_id = $user_id;
        $this->status = $status;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        self::sendEmail();
    }

    private function sendEmail()
    {
        $userSC = User::where('id', $this->user_id)->first();

        if ($userSC->email) {
            Mail::to($userSC->email)->send(new MailBooking($this->param_mail, 'user', $this->status));
        }
    }
}
