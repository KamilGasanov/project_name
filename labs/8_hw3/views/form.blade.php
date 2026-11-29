<form class="crud-form" method="post" action="{{ $comment->exists ? route($section.'.articles.comments.update', [$article, $comment]) : route($section.'.articles.comments.store', $article) }}">
    @csrf
    @if ($comment->exists)
        @method('PUT')
    @endif

    <div>
        <label for="body">Комментарий</label>
        <textarea id="body" name="body" rows="4" maxlength="3000" required
            @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{ old('body', $comment->body) }}</textarea>
        @error('body') <p id="body-error" class="crud-error">{{ $message }}</p> @enderror
    </div>
    <button class="crud-button" type="submit">{{ $comment->exists ? 'Сохранить' : 'Добавить комментарий' }}</button>
</form>
