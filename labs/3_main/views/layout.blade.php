<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Учебный сайт</title>
    <style>
        .nav-logout button {
            border: 0;
            border-radius: .4rem;
            padding: .45rem .65rem;
            background: transparent;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }
        .nav-logout button:hover, .nav-logout button:focus-visible { background: #334e6d; }
        * { box-sizing: border-box; }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background: #f1f5f9;
            color: #17263b;
            font: 1rem/1.6 system-ui, sans-serif;
        }
        .container { width: min(52rem, calc(100% - 2rem)); margin-inline: auto; }
        header { background: #17263b; }
        nav { display: flex; flex-wrap: wrap; gap: .5rem; padding-block: .75rem; }
        nav a { color: #fff; text-decoration: none; padding: .4rem .75rem; border-radius: .4rem; }
        nav a:hover, nav a[aria-current="page"] { background: #334e6d; }
        main { flex: 1; padding-block: clamp(2rem, 8vw, 5rem); }
        article {
            background: #fff;
            border: 1px solid #dae3ed;
            border-radius: 1rem;
            padding: clamp(1.25rem, 5vw, 3rem);
        }
        h1 { margin: 0 0 1rem; font-size: clamp(1.8rem, 5vw, 2.75rem); line-height: 1.15; }
        p:last-child, dl:last-child { margin-bottom: 0; }
        dt { font-weight: 650; }
        dd { margin: 0 0 .75rem; overflow-wrap: anywhere; }
        dd:last-child { margin-bottom: 0; }
        footer { border-top: 1px solid #dae3ed; padding-block: 1rem; }
    </style>
    @stack('styles')
    <style>
        .reader-notifications { position: relative; align-self: center; color: #fff; }
        .reader-notifications summary { cursor: pointer; padding: .45rem .65rem; }
        .reader-notifications-list {
            position: absolute;
            z-index: 2;
            width: min(20rem, calc(100vw - 2rem));
            max-height: 18rem;
            overflow: auto;
            margin: .25rem 0 0;
            padding: .5rem;
            border: 1px solid #dae3ed;
            border-radius: .5rem;
            background: #fff;
            color: #17263b;
            list-style: none;
            overflow-wrap: anywhere;
        }
        .reader-notifications-list li { padding: .3rem; }
        .reader-notifications-list button {
            padding: .2rem;
            border: 0;
            background: none;
            color: #243d83;
            font: inherit;
            text-align: left;
            text-decoration: underline;
            cursor: pointer;
        }
        @media (max-width: 43rem) {
            .reader-notifications { flex-basis: 100%; }
        }
    </style>
    @php
        $pusher = config('broadcasting.connections.pusher');
        $liveNotifications = config('broadcasting.default') === 'pusher' && filled($pusher['key'] ?? null)
            && filled($pusher['secret'] ?? null) && filled($pusher['app_id'] ?? null)
            && (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')));
    @endphp
    @if ($liveNotifications)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <header>
        <nav class="container" aria-label="Основное меню">
            @php
                $routePrefix = match (true) {
                    request()->routeIs('lab18.*') => 'lab18.',
                    request()->routeIs('lab17.*') => 'lab17.',
                    request()->routeIs('lab16.*') => 'lab16.',
                    request()->routeIs('lab15.*') => 'lab15.',
                    request()->routeIs('lab14.*') => 'lab14.',
                    request()->routeIs('lab13.*') => 'lab13.',
                    request()->routeIs('lab12.*') => 'lab12.',
                    request()->routeIs('lab11.*') => 'lab11.',
                    request()->routeIs('lab10.*') => 'lab10.',
                    request()->routeIs('lab9.*') => 'lab9.',
                    request()->routeIs('lab8.*') => 'lab8.',
                    request()->routeIs('lab7.*') => 'lab7.',
                    request()->routeIs('lab6.*') => 'lab6.',
                    request()->routeIs('lab4.*') => 'lab4.',
                    default => 'lab3.',
                };
            @endphp
            @foreach (['home' => 'Главная', 'about' => 'О нас', 'contacts' => 'Контакты'] as $page => $label)
                <a href="{{ route($routePrefix.$page) }}" @if (request()->routeIs($routePrefix.$page)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            @if (request()->routeIs('lab18.*', 'lab17.*', 'lab13.*', 'lab8.*', 'lab10.*', 'lab11.*'))
                @can('review-comments')
                    <a href="{{ route('lab13.queue') }}" @if (request()->routeIs('lab13.queue')) aria-current="page" @endif>Модерация</a>
                @endcan
            @endif
            @if (request()->routeIs('lab18.*', 'lab17.*', 'lab12.*', 'lab10.*', 'lab7.*', 'lab8.*'))
                @can('create', \App\Models\Article::class)
                    @php($createRoute = request()->routeIs('lab18.*', 'lab17.*', 'lab12.*') ? $routePrefix.'articles.create' : 'lab7.articles.create')
                    <a href="{{ route($createRoute) }}">Создать новость</a>
                @endcan
            @endif
            @if (request()->routeIs('lab7.*', 'lab8.*', 'lab9.*'))
                <a href="{{ route('lab10.home') }}">Новости и роли</a>
            @endif
            @include('lab16::notifications')
            @if (request()->routeIs('lab16.*'))
                @auth('web')
                    <form class="nav-logout" method="post" action="{{ route('lab9.logout') }}">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                @endauth
            @endif
        </nav>
    </header>
    <main class="container">
        <article>
            @yield('content')
            @if ($liveNotifications)
                <div id="app" data-pusher-key="{{ $pusher['key'] }}" data-pusher-cluster="{{ $pusher['options']['cluster'] }}" data-show-connection="{{ request()->routeIs('lab15.home') ? 'yes' : 'no' }}"></div>
            @endif
        </article>
    </main>
    <footer>
        <div class="container">Гасанов Камиль Нурбагандович · Группа 251-3210</div>
    </footer>
</body>
</html>
