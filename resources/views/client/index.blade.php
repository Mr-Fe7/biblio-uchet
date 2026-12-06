@extends('layouts.app')

@section('content')
<h1>Каталог книг</h1>
@forelse($books as $book)
    <p><a href="{{ route('books.order', $book) }}">{{ $book->title }}</a> — {{ $book->author }}</p>
@empty
    <p>Книг пока нет.</p>
@endforelse
@endsection
