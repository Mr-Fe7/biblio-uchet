<?php
namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login(): void
    {
        $this->post(route('register'), [])->assertSessionHasErrors(['login', 'name', 'phone', 'email', 'password']);
        $data = ['login'=>'user1', 'name'=>'Иван', 'phone'=>'123', 'email'=>'reader@example.test', 'password'=>'1', 'password_confirmation'=>'1'];
        $this->post(route('register'), $data)->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['login'=>'user1']);
        $this->post(route('register'), $data)->assertSessionHasErrors('login');
        $this->post(route('login'), ['login'=>'user1', 'password'=>'wrong'])->assertSessionHasErrors('login');
        $this->post(route('login'), ['login'=>'user1', 'password'=>'1'])->assertRedirect(route('home'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_customer_can_order_book(): void
    {
        $user = User::create(['login'=>'user1', 'name'=>'Иван', 'phone'=>'123', 'email'=>'reader@example.test', 'password'=>'1']);
        $book = Book::create(['title'=>'Книга', 'author'=>'Автор', 'year'=>2020, 'genre'=>'Роман']);
        $this->actingAs($user)->get(route('home'))->assertOk()->assertSee('Книга');
        $this->get(route('books.order', $book))->assertOk()->assertSee('Книга');
        $this->post(route('client.store'), ['book_id'=>$book->id, 'delivery_address'=>''])->assertSessionHasErrors('delivery_address');
        $this->post(route('client.store'), ['book_id'=>$book->id, 'delivery_address'=>'Москва'])->assertRedirect(route('home'));
        $this->assertDatabaseHas('orders', ['user_id'=>$user->id, 'book_id'=>$book->id, 'delivery_address'=>'Москва']);
        $this->get(route('admin.index'))->assertForbidden();
    }

    public function test_admin_catalog_and_unfinished_actions(): void
    {
        $this->seed();
        $this->post(route('login'), ['login'=>'Admin', 'password'=>'Admin@Biblio'])->assertRedirect(route('home'));
        $book = Book::create(['title'=>'Книга', 'author'=>'Автор', 'year'=>2020, 'genre'=>'Роман']);
        $this->get(route('admin.index'))->assertOk()->assertSee('Книга')->assertSee('просмотр заказов и изменение статусов пока не реализованы');
        $this->post('/admin/books', [])->assertNotFound();
        $this->delete('/admin/books/'.$book->id)->assertNotFound();
        $this->patch('/admin/orders/1', ['status'=>'Доставлено'])->assertNotFound();
        $this->assertDatabaseHas('books', ['id'=>$book->id]);
    }
}
