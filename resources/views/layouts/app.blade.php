<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>БиблиоУчёт</title>
</head>
<body>
    <header>
        <strong>БиблиоУчёт</strong>
        <nav>
            @auth
                <span>{{ auth()->user()->name }}</span> |
                <a href="{{ route('home') }}">Главная</a>
                @if(auth()->user()->is_admin)
                    | <a href="{{ route('admin.index') }}">Админ-панель</a>
                @endif
                <form class="inline" action="{{ route('logout') }}" method="post">
                    @csrf
                    <button class="light">Выход</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a> |
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </nav>
    </header>

    <main>
        @if(session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="notice">
                @foreach($errors->all() as $error)
                    <div class="error">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
