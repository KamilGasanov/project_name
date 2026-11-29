@extends('lab9::layout')

@section('title', 'Регистрация')

@section('auth-content')
    <h1>Регистрация</h1>
    <form class="crud-form" method="post" action="{{ route('lab9.register.store') }}">
        @csrf
        @include('lab9::field', ['name' => 'name', 'label' => 'Имя', 'type' => 'text', 'autocomplete' => 'name'])
        @include('lab9::field', ['name' => 'email', 'label' => 'Электронная почта', 'type' => 'email', 'autocomplete' => 'email'])
        @include('lab9::field', ['name' => 'password', 'label' => 'Пароль (минимум 8 символов)', 'type' => 'password', 'autocomplete' => 'new-password'])
        @include('lab9::field', ['name' => 'password_confirmation', 'label' => 'Повторите пароль', 'type' => 'password', 'autocomplete' => 'new-password'])
        <button class="crud-button" type="submit">Зарегистрироваться</button>
    </form>
    <p><a href="{{ route('lab9.login') }}">Уже есть аккаунт? Войти</a></p>
@endsection
