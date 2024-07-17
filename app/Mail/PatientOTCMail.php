<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientOTCMail extends Mailable
{
    use Queueable, SerializesModels;
public $user;
public $groupcode;
public $practitioner;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $groupcode, $practitioner)
    {
        $this->user = $user;
        $this->groupcode = $groupcode;
        $this->practitioner = $practitioner;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.patientotc')
        ->subject('One Time Code To Access Your Health Data')
        ->from("hello@trusthash.net", "MediStore");
    }
}
