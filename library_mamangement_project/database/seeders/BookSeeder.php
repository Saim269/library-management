<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([

            [
                'title' => 'To Kill a Mockingbird',
                'price' => 'PKR 3,500',
                'author' => 'Harper Lee',
                'publisher' => 'HarperCollins',
                'genre' => 'Southern Gothic, Coming-of-age Fiction',
                'gallery' => 'book1.jpg',
            ],

            [
                'title' => 'Peer-e-Kamil',
                'price' => 'PKR 1,200',
                'author' => 'Umera Ahmed',
                'publisher' => 'Ferozsons',
                'genre' => 'Spiritual Fiction, Romance',
                'gallery' => 'book2.jpg',
            ],

            [
                'title' => 'Aangan',
                'price' => 'PKR 800',
                'author' => 'Khadija Mastoor',
                'publisher' => 'Sang-e-Meel Publications',
                'genre' => 'Urdu Literature, Historical Fiction',
                'gallery' => 'book3.jpg',
            ],

            [
                'title' => 'The Alchemist',
                'price' => 'PKR 1,000',
                'author' => 'Paulo Coelho',
                'publisher' => 'HarperCollins',
                'genre' => 'Arabic Translation, Philosophical Fiction',
                'gallery' => 'book4.jpg',
            ],

            [
                'title' => 'The Rubaiyat of Omar Khayyam',
                'price' => 'PKR 900',
                'author' => 'Omar Khayyam',
                'publisher' => 'Penguin Classics',
                'genre' => 'Persian Poetry, Philosophy',
                'gallery' => 'book5.jpg',
            ]

        ]);
    }
}