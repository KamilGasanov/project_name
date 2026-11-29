@extends('lab9::layout')

@section('title', 'Вход и регистрация')

@section('auth-content')
    <h1>Вход и регистрация</h1>
    <div class="auth-home-actions">
        @auth('web')
            <a class="crud-button" href="{{ route('lab9.account') }}">Личный кабинет</a>
            <form method="post" action="{{ route('lab9.logout') }}">
                @csrf
                <button class="crud-button" type="submit">Выйти</button>
            </form>
        @else
            <a class="crud-button" href="{{ route('lab9.login') }}">Войти</a>
            <a class="auth-secondary" href="{{ route('lab9.register') }}">Создать аккаунт</a>
        @endauth
    </div>
@endsection
