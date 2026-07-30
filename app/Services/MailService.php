<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Mail\AdminContactMail;
use App\Mail\UserConfirmationMail;


class MailService
{

    public function sendAdmin(array $data)
    {

        Mail::to(
            config('mail.admin')
        )
        ->send(
            new AdminContactMail($data)
        );

    }



    public function sendClient(
        array $data,
        string $message
    ){

        Mail::to(
            $data['email']
        )
        ->send(
            new UserConfirmationMail(
                $data,
                $message
            )
        );

    }

}