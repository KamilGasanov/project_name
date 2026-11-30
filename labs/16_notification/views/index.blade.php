@extends('lab7::layout')

@section('title', 'Уведомления читателей')

@section('crud-content')
    <h1>Уведомления читателей</h1>
    @can('create', \App\Models\Article::class)
        <p>После публикации читатели получат уведомление в меню сайта.</p>
        <a class="crud-button" href="{{ route('lab16.articles.create') }}">Создать новость</a>
    @else
        <p>Новые статьи появляются в меню «Уведомления». Нажмите на заголовок, чтобы открыть статью.</p>
        @guest
            <a href="{{ route('lab9.login') }}">Войти</a>
        @endguest
    @endcan
@endsection
