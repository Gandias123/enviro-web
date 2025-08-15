<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailBooking extends Mailable
{
    use Queueable, SerializesModels;
    public $param_mail;
    public $type_user;
    public $status;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($param_mail, $type_user, $status)
    {
        $this->param_mail = $param_mail;
        $this->type_user = $type_user;
        $this->status = $status;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        if ($this->type_user == 'user') {
            # code...
            return $this
                ->subject('Informasi Pemesanan')
                ->markdown('emails.bookingMail');
        } else {
            return $this
                ->subject('Informasi Pemesanan')
                ->markdown('emails.bookingMailAdmin');
        }
    }
}
