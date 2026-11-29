@extends('lab7::layout')

@section('title', 'Почтовые уведомления')

@section('crud-content')
    <h1>Почтовые уведомления</h1>
    <p>После добавления новости модератору отправляется письмо с заголовком, датой публикации и ссылкой на статью.</p>
    @can('create', \App\Models\Article::class)
        <a class="crud-button" href="{{ route('lab12.articles.create') }}">Создать новость</a>
    @else
        <a href="{{ route('lab9.login') }}">Войти как модератор</a>
    @endcan
@endsection
