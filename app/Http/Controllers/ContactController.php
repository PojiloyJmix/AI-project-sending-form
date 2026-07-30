<?php

public function store(
    Request $request,
    ContactService $service
)
{

    $data = $request->validate([

        'name'=>'required|string',
        'phone'=>'required|string',
        'email'=>'required|email',
        'message'=>'required|string'

    ]);


    $service->handle($data);


    return response()->json([

        'success'=>true,
        'message'=>'Заявка отправлена'

    ]);

}