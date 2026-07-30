<?php

use App\Models\Cart;

$total = 0;

if (Session::has('user')) {
    $total = Cart::where('user_id', Session::get('user')->id)->count();
}

?>

<nav class="navbar navbar-default">
    <div class="container-fluid">

        <!-- Navbar Header -->
        <div class="navbar-header">

            <button type="button"
                    class="navbar-toggle collapsed"
                    data-toggle="collapse"
                    data-target="#navbar-collapse">

                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>

            </button>

            <a class="navbar-brand" href="/">
                BOOK STORE
            </a>

        </div>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbar-collapse">

            <!-- Left Menu -->
            <ul class="nav navbar-nav">

                <li>
                    <a href="/">
                        Home
                    </a>
                </li>

                <li>
                    <a href="/orders">
                        Orders
                    </a>
                </li>

            </ul>

            <!-- Search -->
            <form class="navbar-form navbar-left search-form"
                  action="/search"
                  method="GET">

                <div class="search-box">

                    <input type="text"
                           name="query"
                           class="form-control search-input"
                           placeholder="Search books, authors...">

                    <button type="submit" class="search-btn">
                        <span class="glyphicon glyphicon-search"></span>
                    </button>

                </div>

            </form>

            <!-- Right Menu -->
            <ul class="nav navbar-nav navbar-right">

                <!-- Cart -->
                <li>
                    <a href="/cart">
                        <span class="glyphicon glyphicon-shopping-cart"></span>
                        Cart
                        <span class="badge">{{ $total }}</span>
                    </a>
                </li>

                @if(Session::has('user'))

                <!-- User Dropdown -->
                <li class="dropdown">

                    <a href="#"
                       class="dropdown-toggle"
                       data-toggle="dropdown">

                        <span class="glyphicon glyphicon-user"></span>

                        {{ Session::get('user')->name }}

                        <span class="caret"></span>

                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a href="/profile">
                                <span class="glyphicon glyphicon-user"></span>
                                My Profile
                            </a>
                        </li>

                        <li>
                            <a href="/orders">
                                <span class="glyphicon glyphicon-book"></span>
                                My Orders
                            </a>
                        </li>

                        <li role="separator" class="divider"></li>

                        <li>
                            <a href="/logout">
                                <span class="glyphicon glyphicon-log-out"></span>
                                Logout
                            </a>
                        </li>

                    </ul>

                </li>

                @else

                <!-- Login -->
                <li>

                    <a href="/login">

                        <span class="glyphicon glyphicon-log-in"></span>

                        Login

                    </a>

                </li>

                @endif

            </ul>

        </div>

    </div>
</nav>