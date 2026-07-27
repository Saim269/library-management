<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('books')->insert(
            [
    [
    'title'=>'To Kill a Mockingbird',
    "price"=>"PKR 3,500",
    "author"=>"Harper Lee",
    "publisher"=>"HarperCollins",
    "genre"=>"Southern Gothic, Coming-of-age Fiction",
    "gallery"=>"https://www.google.com/search?sca_esv=dde3a9518543860a&sxsrf=APpeQntv5av3c8cm41AcvA4nQ3ia_n8K7A:1785143854081&udm=2&fbs=ABfTbFVyMZGZf1hfvX9uKjN_-G8c4u0nXx4bEIpwm1lnNH832cSpkWkfSwsmpNIrD_OQ-UfVcuk_CN5lZ7ooDDWHK2Mvzz3zSAVajbtoCgDcY4ClkpnpXdXCPcHNFE1ePKZJPcpAdg4MA6gz4tCjXR9DzC4e7mwSEswnIhnLuVjqj9eVZITNv7VsaLBY2Bh-1FrQDoY9Ep1F&q=to+kill+a+mockingbird&sa=X&sqi=2&ved=2ahUKEwjOoa6Kw_KVAxVOVqQEHR0KOCIQtKgLegQILRAB&biw=1366&bih=641&dpr=1#sv=CAMSURoyKhBlLWFxR0E1aFM4RjRub2NNMg5hcUdBNWhTOEY0bm9jTToObGoyLUMwdWt2eWpkdU0gBCoXCgFzEhBlLWFxR0E1aFM4RjRub2NNGAEwARgHIPucqtAISggQARgBIAEoAQ",
    ],

     [
       
        'title'=>'Peer-e-Kamil',
        'price'=>'PKR 1,200',
        'author'=>'Umera Ahmed',
        'publisher'=>'Ferozsons',
        'genre'=>'Spiritual Fiction, Romance',
        "gallery"=>"https://www.goodreads.com/book/show/3260388-peer-e-kamil",

    ],
    [
     
        'title'=>'Aangan',
        'price'=>'PKR 800',
        'author'=>'Khadija Mastoor',
        'publisher'=>'Sang-e-Meel Publications',
        'genre'=>'Urdu Literature, Historical Fiction',
        "gallery"=>"https://www.goodreads.com/book/show/4108195-aangan",
    ],
    [
      
        'title'=>'The Alchemist',
        'price'=>'PKR 1,000',
        'author'=>'Paulo Coelho',
        'publisher'=>'HarperCollins',
        'genre'=>'Arabic Translation, Philosophical Fiction',
        "gallery"=>"https://www.google.com/imgres?q=Alchemist&imgurl=https%3A%2F%2Fm.media-amazon.com%2Fimages%2FI%2F81ZtAPCqyGL._AC_UF1000%2C1000_QL80_.jpg&imgrefurl=https%3A%2F%2Fwww.amazon.com%2FAlchemist-Graphic-Novel-illustrated-interpretation%2Fdp%2F0062024329&docid=zYQEFPFcrSWU6M&tbnid=pUMQNVlKRmWrWM&vet=12ahUKEwiKoouF0vKVAxUSUqQEHUTnLyUQnPAOegQIQhAA..i&w=662&h=1000&hcb=2&ved=2ahUKEwiKoouF0vKVAxUSUqQEHUTnLyUQnPAOegQIQhAA",
    ],
    
    [
     
        'title'=>'The Rubaiyat of Omar Khayyam',
        'price'=>'PKR 900',
        'author'=>'Omar Khayyam',
        'publisher'=>'Penguin Classics',
        'genre'=>'Persian Poetry, Philosophy',
        "gallery"=>"https://www.google.com/imgres?q=The%20Rubaiyat%20of%20Omar%20Khayyam&imgurl=https%3A%2F%2Fcdn.kobo.com%2Fbook-images%2Fbe6462d9-8237-45a8-8269-8b1b86e6b13d%2F1200%2F1200%2FFalse%2Fthe-rubaiyat-of-omar-khayyam-1.jpg&imgrefurl=https%3A%2F%2Fwww.kobo.com%2Fus%2Fen%2Febook%2Fthe-rubaiyat-of-omar-khayyam-1%3Fsrsltid%3DAfmBOorz7Wp7m8ZwP7Sa7QYXV3ozOOlcadPwmDonbQYYw7sLRgouVXs6&docid=LfmiAihdAMumbM&tbnid=uxN2Fn8g9B5HOM&vet=12ahUKEwjr7eei0vKVAxUmZqQEHdw8L9wQnPAOegQIORAA..i&w=1200&h=1817&hcb=2&ved=2ahUKEwjr7eei0vKVAxUmZqQEHdw8L9wQnPAOegQIORAA",
    ]
    
     ] );
    }
}
