@extends('lab7::layout')

@section('title', 'Модерация комментариев')

@section('crud-content')
    <h1>Модерация комментариев</h1>
    <ul class="crud-list">
        @forelse ($comments as $comment)
            <li>
                <h2><a href="{{ route('lab13.articles.show', $comment->article) }}">{{ $comment->article->title }}</a></h2>
                <strong>{{ $comment->user?->name ?? $comment->author }}</strong>
                <p class="crud-body">{{ $comment->body }}</p>
                <form class="crud-actions" action="{{ route('lab13.review', $comment) }}" method="post">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="body_hash" value="{{ hash('sha256', $comment->body) }}">
                    <button class="crud-button" type="submit" name="status" value="approved">Принять</button>
                    <button class="crud-button crud-danger" type="submit" name="status" value="rejected">Отклонить</button>
                </form>
            </li>
        @empty
            <li>Нет комментариев, ожидающих модерации.</li>
        @endforelse
    </ul>
@endsection
