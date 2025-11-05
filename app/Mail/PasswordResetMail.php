<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $patientName;
    public $loginEmail;
    public $newPassword;

    public function __construct($patientName, $loginEmail, $newPassword)
    {
        $this->patientName = $patientName;
        $this->loginEmail = $loginEmail;
        $this->newPassword = $newPassword;
    }

    public function build()
    {
        return $this->subject('Password Reset - PatientCare System Login Credentials')
                    ->view('emails.password-reset');
    }
}