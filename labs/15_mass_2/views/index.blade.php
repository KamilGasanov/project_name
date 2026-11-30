@extends('lab7::layout')

@section('title', 'Уведомления о новых статьях')

@section('crud-content')
    <h1>Уведомления о новых статьях</h1>
    <p>Оставьте страницу открытой. Когда модератор опубликует новость, здесь появится уведомление со ссылкой на статью.</p>

    @unless (config('broadcasting.default') === 'pusher' && filled(config('broadcasting.connections.pusher.key'))
        && filled(config('broadcasting.connections.pusher.app_id')) && filled(config('broadcasting.connections.pusher.secret')))
        <p>Для подключения укажите данные приложения Pusher в настройках Laravel.</p>
    @endunless

    @can('create', \App\Models\Article::class)
        <a class="crud-button" href="{{ route('lab15.articles.create') }}">Создать новость</a>
    @else
        <a href="{{ route('lab9.login') }}">Войти как модератор</a>
    @endcan
@endsection
