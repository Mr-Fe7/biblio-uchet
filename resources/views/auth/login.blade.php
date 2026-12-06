@extends('layouts.app')

@section('content')
    <h1>Вход</h1>

    <form method="post" action="{{ route('login') }}">
        @csrf
        <p><label>Логин <input name="login" value="{{ old('login') }}" required></label></p>
        <p><label>Пароль <input type="password" name="password" required></label></p>
        <button>Войти</button>
    </form>

    <p><a href="{{ route('register') }}">Регистрация</a></p>
@endsection
