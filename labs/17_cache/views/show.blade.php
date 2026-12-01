@extends('lab8::article')

@section('article-actions')
    <div class="crud-actions">
        @can('update', $article)
            <a class="crud-button" href="{{ route($section.'.articles.edit', $article) }}">Редактировать статью</a>
        @endcan
        @can('delete', $article)
            <form method="post" action="{{ route($section.'.articles.destroy', $article) }}" onsubmit="return confirm('Удалить эту статью?')">
                @csrf
                @method('DELETE')
                <button class="crud-button crud-danger" type="submit">Удалить статью</button>
            </form>
        @endcan
    </div>
@endsection
