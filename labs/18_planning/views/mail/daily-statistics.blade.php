<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Статистика сайта за {{ $date }}</title>
</head>
<body>
    <h1>Статистика сайта за {{ $date }}</h1>
    <ul>
        <li>Просмотров статей: <strong>{{ $articleViews }}</strong></li>
        <li>Новых комментариев: <strong>{{ $newComments }}</strong></li>
    </ul>
</body>
</html>
