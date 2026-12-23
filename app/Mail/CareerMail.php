<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CareerMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    private $data;

    public function __construct($data)
    {
        //
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        return $this->markdown('emails.application', [
            'name' => $this->data['name'],
            'phone' => $this->data['phone'],
            'email' => $this->data['email'],
            'message' => $this->data['description'],
            'position' => $this->data['job'],
            'link_your_cv' => url($this->data['file']),
        ])->subject('Hồ sơ ứng tuyển vị trí '.$this->data['job'].' của '.$this->data['name']);
    }
}
