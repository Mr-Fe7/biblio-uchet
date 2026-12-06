@extends('layouts.app')

@section('content')
    <p><a href="{{ route('home') }}">К каталогу</a></p>
    <h1>Заказ книги</h1>
    <p>{{ $book->title }} — {{ $book->author }}, {{ $book->year }}, {{ $book->genre }}</p>

    <form method="post" action="{{ route('client.store') }}">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">
        <p><label>Адрес доставки <input name="delivery_address" value="{{ old('delivery_address') }}" required></label></p>
        <button>Оформить заказ</button>
    </form>
@endsection
