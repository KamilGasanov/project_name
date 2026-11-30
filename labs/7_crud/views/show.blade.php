@extends('lab7::layout')

@section('title', $article->title)

@section('crud-content')
    @php
        $section = match (true) {
            request()->routeIs('lab16.*') => 'lab16',
            request()->routeIs('lab15.*') => 'lab15',
            request()->routeIs('lab14.*') => 'lab14',
            request()->routeIs('lab12.*') => 'lab12',
            default => 'lab7',
        };
    @endphp
    <p><a href="{{ route($section.'.home') }}">{{ in_array($section, ['lab15', 'lab16'], true) ? 'К уведомлениям' : 'К списку статей' }}</a></p>
    <h1>{{ $article->title }}</h1>
    <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d.m.Y') }}</time>
    <p class="crud-body">{{ $article->body }}</p>

    <div class="crud-actions">
        @can('update', $article)
            <a class="crud-button" href="{{ route('lab7.articles.edit', $article) }}">Редактировать</a>
        @endcan
        @can('delete', $article)
        <form method="post" action="{{ route('lab7.articles.destroy', $article) }}" onsubmit="return confirm('Удалить эту статью?')">
            @csrf
            @method('DELETE')
            <button class="crud-button crud-danger" type="submit">Удалить</button>
        </form>
        @endcan
    </div>
@endsection
