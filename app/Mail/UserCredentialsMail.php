<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $username;
    public $email;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct($username,$email, $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your PatientCare Account Credentials')
                    ->markdown('emails.user-credentials');
    }
}
