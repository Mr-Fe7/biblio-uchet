<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $r)
    {
        if ($r->user()->is_admin) {
            return redirect()->route('admin.index');
        }

        return view('client.index', ['books' => Book::orderBy('title')->get()]);
    }

    public function orderForm(Request $r, Book $book)
    {
        abort_if($r->user()->is_admin, 403);

        return view('client.order', ['book' => $book]);
    }

    public function store(Request $r)
    {
        abort_if($r->user()->is_admin, 403);
        $data = $r->validate([
            'book_id' => ['required', 'exists:books,id'],
            'delivery_address' => ['required', 'string', 'max:255'],
        ]);
        $book = Book::findOrFail($data['book_id']);
        Order::create([
            'user_id' => $r->user()->id,
            'book_id' => $book->id,
            'book_title' => $book->title,
            'delivery_address' => $data['delivery_address'],
            'status' => 'В обработке',
        ]);

        return redirect()->route('home')->with('success', 'Заказ создан.');
    }

    public function admin(Request $request)
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.index', [
            'books' => Book::orderBy('title')->get(),
        ]);
    }
}
