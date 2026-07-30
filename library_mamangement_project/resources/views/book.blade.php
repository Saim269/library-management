search 
@extends('master')

@section('content')

<div class="container custom-book">

 <!-- Professional Book Slider -->

<div id="myCarousel"
     class="carousel slide modern-slider"
     data-ride="carousel"
     data-interval="4000">


    <!-- Indicators -->

    <ol class="carousel-indicators">

        @foreach($products as $key => $item)

        <li data-target="#myCarousel"
            data-slide-to="{{ $key }}"
            class="{{ $key == 0 ? 'active' : '' }}">
        </li>

        @endforeach

    </ol>



    <!-- Slides -->

    <div class="carousel-inner">


        @foreach($products as $item)

        <div class="item {{ $loop->first ? 'active' : '' }}">


            <div class="slider-content">


                <!-- LEFT SIDE TEXT -->

                <div class="slider-info">


                    <h1>
                        {{ $item->title }}
                    </h1>


                    <h3>
                        By {{ $item->author }}
                    </h3>


                    <p>
                        {{ $item->description }}
                    </p>


                    <a href="/detail/{{$item->id}}" 
                       class="btn btn-warning slider-btn">

                        View Book

                    </a>


                </div>



                <!-- RIGHT SIDE BOOK IMAGE -->

                <div class="slider-book-image">


                    <img class="slider-image"
                         src="{{ asset('images/'.$item->gallery) }}">


                </div>


            </div>


        </div>


        @endforeach


    </div>



    <!-- Controls -->

    <a class="left carousel-control modern-control"
       href="#myCarousel"
       data-slide="prev">

        <span class="glyphicon glyphicon-chevron-left"></span>

    </a>



    <a class="right carousel-control modern-control"
       href="#myCarousel"
       data-slide="next">

        <span class="glyphicon glyphicon-chevron-right"></span>

    </a>


</div>


    <!-- Trending Products -->

    <div class="trending-wrapper">

        <h2>Trending Products</h2>


        <div class="trending-row">


            @foreach($products as $item)


            <div class="trending-item">


                <div class="thumbnail">


                    <a href="/detail/{{$item->id}}">


                        <img class="trending-img"
                             src="{{ asset('images/'.$item->gallery) }}"
                             alt="{{ $item->title }}">


                    </a>



                    <div class="caption">


                        <h4>{{ $item->title }}</h4>


                        <p>{{ $item->author }}</p>


                    </div>


                </div>


            </div>


            @endforeach


        </div>


    </div>


</div>


@endsection