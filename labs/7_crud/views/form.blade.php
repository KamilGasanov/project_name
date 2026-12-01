@extends('lab7::layout')

@section('title', $article->exists ? 'Редактирование статьи' : 'Новая статья')

@section('crud-content')
    <h1>@yield('title')</h1>
    @php
        $section = match (true) {
            request()->routeIs('lab18.*') => 'lab18',
            request()->routeIs('lab17.*') => 'lab17',
            request()->routeIs('lab16.*') => 'lab16',
            request()->routeIs('lab15.*') => 'lab15',
            request()->routeIs('lab14.*') => 'lab14',
            request()->routeIs('lab12.*') => 'lab12',
            default => 'lab7',
        };
        $editSection = in_array($section, ['lab17', 'lab18'], true) ? $section : 'lab7';
    @endphp
    <form class="crud-form" method="post" action="{{ $article->exists ? route($editSection.'.articles.update', $article) : route($section.'.articles.store') }}">
        @csrf
        @if ($article->exists)
            @method('PUT')
        @endif

        <div>
            <label for="title">Заголовок</label>
            <input id="title" name="title" value="{{ old('title', $article->title) }}" maxlength="255" required
                @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
            @error('title') <p class="crud-error" id="title-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="body">Текст статьи</label>
            <textarea id="body" name="body" rows="8" required
                @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $article->body) }}</textarea>
            @error('body') <p class="crud-error" id="body-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="published_at">Дата публикации</label>
            <input id="published_at" name="published_at" type="date" value="{{ old('published_at', $article->published_at?->toDateString() ?? today()->toDateString()) }}" required
                @error('published_at') aria-invalid="true" aria-describedby="date-error" @enderror>
            @error('published_at') <p class="crud-error" id="date-error">{{ $message }}</p> @enderror
        </div>
        <div class="crud-actions">
            <button class="crud-button" type="submit">Сохранить</button>
            <a href="{{ $article->exists ? route($editSection.'.articles.show', $article) : route($section.'.home') }}">Отмена</a>
        </div>
    </form>
@endsection
