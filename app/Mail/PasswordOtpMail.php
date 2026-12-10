<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $validMinutes;

    public function __construct($otp, $validMinutes = 5)
    {
        $this->otp = $otp;
        $this->validMinutes = $validMinutes;
    }

    public function build()
    {
        return $this->subject('Kode Verifikasi - Campus Map UNESA')
                    ->view('emails.password-otp')
                    ->with([
                        'otp' => $this->otp,
                        'validMinutes' => $this->validMinutes
                    ]);
    }
}
