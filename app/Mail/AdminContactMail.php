<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AdminContactMail extends Mailable
{
    public function __construct(
        public array $data
    ) {}


    public function build()
    {
        return $this
            ->subject('Новая заявка с сайта')
            ->view('emails.admin.contact');
    }
}