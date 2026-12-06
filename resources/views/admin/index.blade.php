@extends('layouts.app')

@section('content')
<h1>Панель администратора</h1>
<p>Добавление и удаление книг, просмотр заказов и изменение статусов пока не реализованы.</p>
<h2>Книги</h2>
@forelse($books as $book)
    <p>{{ $book->title }} — {{ $book->author }}</p>
@empty
    <p>Книг пока нет.</p>
@endforelse
@endsection
