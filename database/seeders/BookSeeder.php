<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'The Midnight Library',
            'description' => 'A woman explores infinite lives to find her true purpose.',
            'price' => 300000,
            'stock' => 10,
            'cover_photo' => 'TML.jpg',
            'genre_id' => 1,
            'author_id' => 1
        ]);

        Book::create([
            'title' => 'Koala Kumal',
            'description' => 'A man heals heartbreak through humor, reflection, and unexpected love.',
            'price' => 100000,
            'stock' => 25,
            'cover_photo' => 'KKR.jpg',
            'genre_id' => 3,
            'author_id' => 2
        ]);

        Book::create([
            'title' => 'The Metamorphosis',
            'description' => 'A man wakes up transformed into a giant insect overnight.',
            'price' => 250000,
            'stock' => 5,
            'cover_photo' => 'FK_TM.jpg',
            'genre_id' => 4,
            'author_id' => 3
        ]);

        Book::create([
            'title' => 'The Bell Jar',
            'description' => 'A young woman struggles with identity, depression, and societal pressure.',
            'price' => 250000,
            'stock' => 7,
            'cover_photo' => 'TBJ_SP.jpg',
            'genre_id' => 4,
            'author_id' => 4
        ]);

        Book::create([
            'title' => 'Normal People',
            'description' => 'Two complex lovers navigate intimacy, power, and emotional vulnerability together.',
            'price' => 200000,
            'stock' => 2,
            'cover_photo' => 'NP_SR.jpg',
            'genre_id' => 3,
            'author_id' => 5
        ]);
    }
}
