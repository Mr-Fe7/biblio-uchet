@extends('layouts.app')

@section('content')
    <h1>Регистрация</h1>

    <form method="post" action="{{ route('register') }}">
        @csrf
        <p><label>Логин <input name="login" value="{{ old('login') }}" required></label></p>
        <p><label>ФИО <input name="name" value="{{ old('name') }}" required></label></p>
        <p><label>Телефон (8XXXXXXXXXX) <input name="phone" value="{{ old('phone') }}" required></label></p>
        <p><label>Email <input type="email" name="email" value="{{ old('email') }}" required></label></p>
        <p><label>Пароль <input type="password" name="password" required></label></p>
        <p><label>Повтор пароля <input type="password" name="password_confirmation" required></label></p>
        <button>Зарегистрироваться</button>
    </form>
@endsection
