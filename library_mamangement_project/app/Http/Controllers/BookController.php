<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Cart;

class BookController extends Controller
{
   function index()
{
    $data = Book::all();

    $cartCount = 0;

    if(session()->has('user'))
    {
        $cartCount = Cart::where(
            'user_id',
            session()->get('user')->id
        )->count();
    }

    return view('book',[
        'products'=>$data,
        'cartCount'=>$cartCount
    ]);
}

    function detail($id)
    {
        $book = Book::find($id);

        return view('detail', ['book'=>$book]);
    }
    
    function search(Request $req){
      $data= Book:: 
      where('title', 'like', '%'.$req->input('query').'%')
      ->get();
      return view('search',['books'=>$data]);
    }
      function addToCart(Request $req)
{
    if($req->session()->has('user'))
    {
        $cart = new Cart;

        $cart->user_id = $req->session()->get('user')->id;

        $cart->book_id = $req->book_id;

        $cart->save();

        return redirect('/');
    }
    else
    {
        return redirect('/login');
    }
}
     
}