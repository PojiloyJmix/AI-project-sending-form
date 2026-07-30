<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Новая заявка</title>
</head>

<body>

<h2>
Новая заявка с сайта
</h2>


<p>
<b>Имя:</b>
{{ $data['name'] }}
</p>


<p>
<b>Email:</b>
{{ $data['email'] }}
</p>


<p>
<b>Телефон:</b>
{{ $data['phone'] }}
</p>


<p>
<b>Сообщение:</b>
</p>

<p>
{{ $data['message'] }}
</p>

</body>
</html>