<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Book store</title>

<link rel="icon" type="image/png" href="{{ asset('images/booklogo.png') }}?v=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>


    <style>
html, body {
    height: 100%;
    margin: 0;
}


body {
    display: flex;
    flex-direction: column;
    background: #f8f9fa;
}


.main-content {
    flex: 1 0 auto;
}


.footer-area {
    flex-shrink: 0;
    margin-top: auto;
}


/* =========================
        LOGIN
========================= */

.custom-login {

    height:500px;

    padding-top:50px;

}


.panel {

    margin-bottom:0 !important;

    border-radius:0 !important;

}



/* =========================
        NAVBAR
========================= */

.navbar {

    background:#ffffff;

    border:none;

    border-radius:0;

    box-shadow:0 2px 12px rgba(0,0,0,.08);

    padding:8px 0;

}


.navbar-brand {

    font-size:26px;

    font-weight:bold;

    color:#0F1111 !important;

}


.navbar-nav > li > a {

    font-size:16px;

    color:#333 !important;

    transition:.3s;

}


.navbar-nav > li > a:hover {

    color:#f0ad4e !important;

}



/* =========================
        SEARCH BAR
========================= */

.search-form {

    width:420px;

    margin-top:4px;

}


.search-form .input-group {

    width:100%;

}


.search-input {

    height:44px !important;

    border:2px solid #f0ad4e !important;

    border-right:none !important;

    border-radius:25px 0 0 25px !important;

    box-shadow:none !important;

    font-size:15px;

    padding-left:18px;

}


.search-input:focus {

    box-shadow:none !important;

    border-color:#ec971f !important;

}


.search-btn {

    height:44px;

    width:55px;

    background:#f0ad4e;

    border:2px solid #f0ad4e;

    border-radius:0 25px 25px 0 !important;

    color:white;

    font-size:18px;

}


.search-btn:hover {

    background:#ec971f;

    color:white;

}


/* =========================
   SMALLER BOOK SLIDER
========================= */

.modern-slider {

    margin-top:20px;

    height:420px;

    border-radius:20px;

    overflow:hidden;

    background:#111;

    box-shadow:0 8px 20px rgba(0,0,0,.25);

}


.carousel-inner,
.item {

    height:420px;

}



.slider-content {

    display:flex;

    height:100%;

    align-items:center;

    padding:30px 60px;

}



/* LEFT SIDE TEXT */

.slider-info {

    width:50%;

    color:white;

}


.slider-info h1 {

    font-size:32px;

    font-weight:700;

    margin-bottom:10px;

}


.slider-info h3 {

    font-size:20px;

    color:#f0ad4e;

}


.slider-info p {

    font-size:15px;

    line-height:1.5;

    color:#ddd;

    max-width:400px;

}



/* RIGHT SIDE IMAGE */

.slider-book-image {

    width:50%;

    display:flex;

    justify-content:center;

    align-items:center;

}


.slider-image {

    width:220px !important;

    height:330px !important;

    object-fit:contain !important;

    border-radius:8px;

    box-shadow:0 8px 20px rgba(0,0,0,.5);

}



/* BUTTON */

.slider-btn {

    margin-top:15px;

    padding:10px 25px;

    border-radius:25px;

    font-size:15px;

}



/* ARROWS */

.modern-control {

    opacity:.8;

}


.modern-control:hover {

    opacity:1;

}


/* INDICATORS */

.carousel-indicators li {

    width:12px;

    height:12px;

    border-radius:50%;

}


.carousel-indicators .active {

    background:#f0ad4e;

}
/* =========================
        TRENDING BOOKS
========================= */


.trending-wrapper {

    margin-top:40px;

    margin-bottom:40px;

}


.trending-wrapper h2 {

    margin-bottom:20px;

    font-weight:bold;

}



.trending-row {

    display:flex;

    overflow-x:auto;

    gap:40px;

    padding-bottom:10px;

    scrollbar-width:none;

}



.trending-row::-webkit-scrollbar {

    display:none;

}



.trending-item {

    flex:0 0 auto;

    width:200px;

}



.thumbnail {

    border:none;

    background:white;

    border-radius:12px;

    padding:15px;

    text-align:center;

    transition:.3s;

}



.thumbnail:hover {

    box-shadow:0 6px 18px rgba(0,0,0,.18);

    transform:translateY(-4px);

}



.trending-img {

    width:150px;

    height:190px;

    object-fit:cover;

    border-radius:8px;

}



.caption h4 {

    font-size:18px;

    font-weight:bold;

    margin-top:10px;

}



.caption p {

    color:gray;

    font-size:14px;

}



/* =========================
        BOOK DETAIL PAGE
========================= */


.book-detail {

    margin-top:40px;

}



.back-btn {

    margin-bottom:25px;

}



.detail-box {

    padding:30px;

    background:white;

    border-radius:15px;

    box-shadow:0 5px 20px rgba(0,0,0,.15);

}



.book-image {

    width:280px;

    height:380px;

    object-fit:contain;

    display:block;

    margin:auto;

}



.book-info {

    padding-left:50px;

}



.book-info h1 {

    font-size:35px;

    font-weight:bold;

    color:#333;

}



.book-info h3,
.book-info h4 {

    color:#555;

}



.action-buttons {

    margin-top:30px;

}



.action-buttons button {

    margin-right:15px;

    padding:12px 25px;

    border-radius:25px;

}


/* =========================
        FOOTER
========================= */

.library-footer{
    background:#222;
    color:#ddd;
    padding:40px 0 20px;
    margin-top:40px;
}

.library-footer h3{
    color:#f0ad4e;
    margin-bottom:20px;
}

.library-footer p{
    line-height:1.8;
}

.footer-links{
    list-style:none;
    padding:0;
}

.footer-links li{
    margin-bottom:10px;
}

.footer-links a{
    color:#ddd;
    text-decoration:none;
}

.footer-links a:hover{
    color:#f0ad4e;
}

.library-footer hr{
    border-color:#555;
}

.copyright{
    text-align:center;
    color:#aaa;
}
/* =========================
        MOBILE
========================= */

/* =========================
        OTHER BOOKS GRID
========================= */

.other-books-wrapper {

    margin-top:50px;
    margin-bottom:50px;

}


.other-books-wrapper h2 {

    font-weight:bold;
    margin-bottom:30px;

}


.other-books-row {

    display:grid;

    grid-template-columns:repeat(5,1fr);

    gap:30px;

}


.other-book-card {

    background:white;

    border-radius:12px;

    padding:15px;

    text-align:center;

    box-shadow:0 5px 15px rgba(0,0,0,.1);

    transition:.3s;

}


.other-book-card:hover {

    transform:translateY(-5px);

    box-shadow:0 8px 20px rgba(0,0,0,.2);

}


.other-book-img {

    width:150px;

    height:220px;

    object-fit:contain;

    border-radius:8px;

}


.other-book-card h4 {

    font-size:17px;

    font-weight:bold;

    margin-top:15px;

}


.other-book-card p {

    color:gray;

}
@media(max-width:768px){


.search-form {

    width:100%;

    margin:10px 0;

}



.slider-image {

    height:350px !important;

    object-fit:contain !important;

}



.modern-caption {

    bottom:50px;

    left:5%;

}



.modern-caption h1 {

    font-size:28px;

}



.modern-caption p {

    font-size:16px;

}



.book-info {

    padding-left:15px;

    margin-top:20px;

}



.book-image {

    width:220px;

    height:300px;

}



/* Responsive */

@media(max-width:992px){

    .other-books-row{

        grid-template-columns:repeat(3,1fr);

    }

}



@media(max-width:600px){

    .other-books-row{

        grid-template-columns:repeat(2,1fr);

    }

}


}

}
    </style>

</head>


<body>


<div class="main-content">

    @include('header')

    @yield('content')

</div>



<footer class="footer-area">

    @include('footer')

</footer>


</body>

</html>