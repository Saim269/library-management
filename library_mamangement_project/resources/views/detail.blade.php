@extends('master')

@section('content')

<div class="container book-detail">

    <a href="/" class="btn btn-default back-btn">
        ← Go Back
    </a>
    


    <div class="row detail-box">


        <!-- Book Image -->
        <div class="col-md-5">

            <img src="{{ asset('images/'.$book->gallery) }}"
                 class="book-image">

        </div>



        <!-- Book Details -->
        <div class="col-md-7 book-info">

            <h1>{{ $book->title }}</h1>

            <hr>

            <h3>
                <strong>Author:</strong> {{ $book->author }}
            </h3>

            <h3>
                <strong>Price:</strong> Rs. {{ $book->price }}
            </h3>

            <h4>
                <strong>Genre:</strong> {{ $book->genre }}
            </h4>

            <h4>
                <strong>Publisher:</strong> {{ $book->publisher }}
            </h4>


            <div class="action-buttons">

               <form action="/add_to_cart" method="POST">
                <input type="hidden" name="book_id" value="{{$book->id}}">
                @csrf
              <button class="btn btn-success">
                    🛒 Add to Cart
                </button>
</form>
                <button class="btn btn-primary">
                    Buy Now
                </button>

            </div>


        </div>


    </div>


</div>

@endsection