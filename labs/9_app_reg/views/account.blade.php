@extends('lab9::layout')

@section('title', 'Личный кабинет')

@section('auth-content')
    <h1>Личный кабинет</h1>
    <dl>
        <dt>Имя</dt>
        <dd>{{ request()->user()->name }}</dd>
        <dt>Электронная почта</dt>
        <dd>{{ request()->user()->email }}</dd>
    </dl>
    <form method="post" action="{{ route('lab9.logout') }}">
        @csrf
        <button class="crud-button" type="submit">Выйти</button>
    </form>
@endsection
