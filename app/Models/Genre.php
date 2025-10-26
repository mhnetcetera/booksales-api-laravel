<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
   private $genres = [
[
        'name' => 'Fantasy',
        'description' => 'Magical worlds, mythical creatures, epic quests, and heroic journeys.'
    ],
    [
        'name' => 'Mystery',
        'description' => 'Suspenseful puzzles, hidden clues, and surprising twists to solve crimes.'
    ],
    [
        'name' => 'Romance',
        'description' => 'Emotional connections, love stories, heartbreak, and personal growth.'
    ],
    [
        'name' => 'Nonfiction',
        'description' => 'Real stories, facts, and insights that inform or inspire readers.'
    ],
    [
        'name' => 'Thriller',
        'description' => 'Fast-paced tension, danger, secrets, and constant high-stakes action.'
    ]
   ];
    
  public function getGenres() {
        return$this->genres;
}
}
