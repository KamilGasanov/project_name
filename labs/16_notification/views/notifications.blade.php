@auth('web')
    @php($reader = auth('web')->user())
    @if ($reader->role?->code === \App\Models\Role::READER)
        @php($notices = $reader->unreadNotifications()->where('type', \App\Notifications\ArticleCreatedNotification::class)->get())

        <details class="reader-notifications">
            <summary>Уведомления ({{ $notices->count() }})</summary>
            <ul class="reader-notifications-list">
                @forelse ($notices as $notice)
                    <li>
                        <form method="post" action="{{ route('lab16.notifications.open', $notice->id) }}">
                            @csrf
                            <button type="submit">{{ $notice->data['title'] }}</button>
                        </form>
                    </li>
                @empty
                    <li>Нет непрочитанных уведомлений.</li>
                @endforelse
                @if ($notices->isNotEmpty())
                    <li>
                        <form method="post" action="{{ route('lab16.notifications.readAll') }}">
                            @csrf
                            <button type="submit">Пометить все прочитанными</button>
                        </form>
                    </li>
                @endif
            </ul>
        </details>
    @endif
@endauth
