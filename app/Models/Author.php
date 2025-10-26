<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
[
        'name' => 'Matt Haig',
        'photo' => 'matt_haig.jpg',
        'bio' => 'A British author known for his uplifting novels like The Midnight Library and Reasons to Stay Alive, exploring mental health, life, and hope.'
    ],
    [
        'name' => 'Raditya Dika',
        'photo' => 'raditya_dika.jpg',
        'bio' => 'An Indonesian writer, comedian, and filmmaker famous for his humorous and relatable books like Kambing Jantan that blend everyday life with comedy.'
    ],
    [
        'name' => 'Franz Kafka',
        'photo' => 'franz_kafka.jpg',
        'bio' => 'A Czech writer whose surreal and existential works, such as The Metamorphosis, explore alienation and the absurdity of modern life.'
    ],
    [
        'name' => 'Sylvia Plath',
        'photo' => 'sylvia_plath.jpg',
        'bio' => 'An American poet and novelist best known for The Bell Jar and her confessional poetry that powerfully explores identity, depression, and self-expression.'
    ],
    [
        'name' => 'Sally Rooney',
        'photo' => 'sally_rooney.jpg',
        'bio' => 'An Irish novelist acclaimed for Normal People and Conversations with Friends, known for her realistic portrayals of modern relationships and emotional intimacy.'
    ]
    ];
        public function getAuthors() {
        return$this->authors;
    }
}
