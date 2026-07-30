<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class UserConfirmationMail extends Mailable
{

    public function __construct(
        public array $data,
        public string $aiMessage
    ){}


    public function build()
    {
        return $this
            ->subject('Ваше сообщение джоставлено')
            ->view(
                'emails.client.contactClient'
            )

            ->view(
                'emails.client.confirmation'
            )

            ->with([

                'data'=>$this->data,
                'aiMessage'=>$this->aiMessage

            ]);
    }
}