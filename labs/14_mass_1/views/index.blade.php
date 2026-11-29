@extends('lab7::layout')

@section('title', 'Очередь почтовых уведомлений')

@section('crud-content')
    <h1>Очередь почтовых уведомлений</h1>
    <p>При создании новости письмо модератору добавляется в очередь. Команда <code>php artisan queue:work</code> обрабатывает задания в фоне.</p>
    @can('create', \App\Models\Article::class)
        <a class="crud-button" href="{{ route('lab14.articles.create') }}">Создать новость</a>
    @else
        <a href="{{ route('lab9.login') }}">Войти как модератор</a>
    @endcan
@endsection
