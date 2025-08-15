<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CreateAccount extends Mailable
{
    use Queueable, SerializesModels;
    public $param_mail;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($param_mail)
    {
        $this->param_mail = $param_mail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
            ->subject('Reset Password Akun Enviro')
            ->markdown('emails.createAccount')
            ->with('email', $this->param_mail['email'])
            ->with('password', $this->param_mail['password']);
    }
}
