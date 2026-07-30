<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Новая заявка</title>
</head>

<body>

<h2>
Здравствуйте, {{ $data['name'] }}!
</h2>


<p>
Спасибо за ваше обращение.
</p>


<p>
{{ $aiMessage }}
</p>


<p>
{!! nl2br(e($aiMessage)) !!}
</p>


<p>
Мы свяжемся с вами в ближайшее время.
</p>


<p>
С уважением,<br>
Команда сайта
</p>

</body>
</html>