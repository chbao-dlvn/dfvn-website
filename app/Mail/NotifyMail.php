<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyMail extends Mailable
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
        return $this->view('emails.contact-form', [
            'name' => $this->data['full_name'],
            'phone' => $this->data['phone'],
            'email' => $this->data['email'],
            'title' => $this->data['title'],
            'contact_time' => $this->data['contact_time'] ?? null,
            'request_consultant' => $this->data['content'],
        ])->subject('Cảm ơn Quý khách '.$this->data['full_name'].' đã liên hệ Daiichi Life Vietnam Fund Management Company');
    }
}
