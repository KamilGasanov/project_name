@extends('lab7::layout')

@section('title', 'Новости и роли')

@section('crud-content')
    <h1>Новости</h1>
    @auth
        <p>{{ auth()->user()->name }} · {{ auth()->user()->role?->name ?? 'Без роли' }} · <a href="{{ route('lab9.account') }}">Личный кабинет</a></p>
    @else
        <p><a href="{{ route('lab9.login') }}">Войти</a> или <a href="{{ route('lab9.register') }}">создать аккаунт</a>, чтобы оставлять комментарии.</p>
    @endauth
    <ul class="crud-list">
        @forelse ($articles as $article)
            <li>
                <h2><a href="{{ route(($section ?? 'lab8').'.articles.show', $article) }}">{{ $article->title }}</a></h2>
                <span>Комментариев: {{ $article->comments_count }}</span>
                @if (($section ?? null) !== 'lab17')
                    @can('update', $article)
                        · <a href="{{ route('lab7.articles.show', $article) }}">Управлять новостью</a>
                    @endcan
                @endif
            </li>
        @empty
            <li>Новостей пока нет.</li>
        @endforelse
    </ul>
    @if ($articles->hasPages())
        <div class="crud-actions" role="navigation" aria-label="Страницы новостей">
            @if ($articles->previousPageUrl())
                <a href="{{ $articles->previousPageUrl() }}" rel="prev">Предыдущая</a>
            @endif
            <span>Страница {{ $articles->currentPage() }} из {{ $articles->lastPage() }}</span>
            @if ($articles->nextPageUrl())
                <a href="{{ $articles->nextPageUrl() }}" rel="next">Следующая</a>
            @endif
        </div>
    @endif
@endsection
