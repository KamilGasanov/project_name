@extends('lab9::layout')

@section('title', 'Вход')

@section('auth-content')
    <h1>Вход</h1>
    <form class="crud-form" method="post" action="{{ route('lab9.login.store') }}">
        @csrf
        @include('lab9::field', ['name' => 'email', 'label' => 'Электронная почта', 'type' => 'email', 'autocomplete' => 'email'])
        @include('lab9::field', ['name' => 'password', 'label' => 'Пароль', 'type' => 'password', 'autocomplete' => 'current-password'])
        <button class="crud-button" type="submit">Войти</button>
    </form>
    <p><a href="{{ route('lab9.register') }}">Создать аккаунт</a></p>
@endsection
