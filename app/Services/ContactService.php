<?php

namespace App\Services;


class ContactService
{

    public function __construct(
        private AIService $aiService,
        private MailService $mailService
    ){}



    public function handle(array $data)
    {

        $aiMessage =
            $this->aiService
                 ->generateClientReply($data);



        $this->mailService
             ->sendAdmin($data);



        $this->mailService
             ->sendClient(
                $data,
                $aiMessage
             );


        return true;

    }

}