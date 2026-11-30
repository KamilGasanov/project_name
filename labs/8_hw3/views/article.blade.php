@extends('lab7::layout')

@section('title', $article->title)

@section('crud-content')
    <p><a href="{{ route($section.'.home') }}">К списку статей</a></p>
    <h1>{{ $article->title }}</h1>
    <p class="crud-body">{{ $article->body }}</p>
    @yield('article-actions')

    <h2>Комментарии</h2>
    <ul class="crud-list">
        @forelse ($comments as $entry)
            <li>
                <strong>{{ $entry->user?->name ?? $entry->author }}</strong>
                <p class="crud-body">{{ $entry->body }}</p>
                @can('manage-comment', $entry)
                <div class="crud-actions">
                    <a href="{{ route($section.'.articles.comments.edit', [$article, $entry]) }}">Редактировать</a>
                    <form method="post" action="{{ route($section.'.articles.comments.destroy', [$article, $entry]) }}" onsubmit="return confirm('Удалить комментарий?')">
                        @csrf
                        @method('DELETE')
                        <button class="crud-button crud-danger" type="submit">Удалить</button>
                    </form>
                </div>
                @endcan
            </li>
        @empty
            <li>Комментариев пока нет.</li>
        @endforelse
    </ul>

    @can('comment', $article)
        <h2>Добавить комментарий</h2>
        @include('lab8::form')
    @else
        @guest
            <p><a href="{{ route('lab9.login') }}">Войдите, чтобы добавить комментарий</a></p>
        @endguest
    @endcan
@endsection
