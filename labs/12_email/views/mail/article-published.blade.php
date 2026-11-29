<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Новая статья</title>
</head>
<body style="margin:24px; font-family:Arial,sans-serif; color:#17263b;">
    <h1>На сайте опубликована новая статья</h1>
    <h2>{{ $article->title }}</h2>
    <p>Дата публикации {{ $article->published_at->format('d.m.Y') }}</p>
    <p><a href="{{ $articleUrl ?? route('lab12.articles.show', $article) }}">Открыть статью</a></p>
</body>
</html>
