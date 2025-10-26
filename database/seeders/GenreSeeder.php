<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
 Genre::create([
    'name' => 'Fantasy',
    'description' => 'Magical worlds, mythical creatures, epic quests, and heroic journeys.'
]);

Genre::create([
    'name' => 'Mystery',
    'description' => 'Suspenseful puzzles, hidden clues, and surprising twists to solve crimes.'
]);

Genre::create([
    'name' => 'Romance',
    'description' => 'Emotional connections, love stories, heartbreak, and personal growth.'
]);

Genre::create([
    'name' => 'Nonfiction',
    'description' => 'Real stories, facts, and insights that inform or inspire readers.'
]);

Genre::create([
    'name' => 'Thriller',
    'description' => 'Fast-paced tension, danger, secrets, and constant high-stakes action.'
]);
    }
}
