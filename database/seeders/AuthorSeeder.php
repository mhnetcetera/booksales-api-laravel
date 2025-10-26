<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name' => 'Matt Haig',
            'photo' => 'matt_haig.jpg',
            'bio' => 'A British author known for his uplifting novels like The Midnight Library and Reasons to Stay Alive, exploring mental health, life, and hope.'
        ]);

        Author::create([
            'name' => 'Raditya Dika',
            'photo' => 'raditya_dika.jpg',
            'bio' => 'An Indonesian writer, comedian, and filmmaker famous for his humorous and relatable books like Kambing Jantan that blend everyday life with comedy.'
        ]);

        Author::create([
            'name' => 'Franz Kafka',
            'photo' => 'franz_kafka.jpg',
            'bio' => 'A Czech writer whose surreal and existential works, such as The Metamorphosis, explore alienation and the absurdity of modern life.'
        ]);

        Author::create([
            'name' => 'Sylvia Plath',
            'photo' => 'sylvia_plath.jpg', // Perhatikan, saya koreksi 'sylvia_plath,jpg' menjadi 'sylvia_plath.jpg'
            'bio' => 'An American poet and novelist best known for The Bell Jar and her confessional poetry that powerfully explores identity, depression, and self-expression.'
        ]);

        Author::create([
            'name' => 'Sally Rooney',
            'photo' => 'sally_rooney.jpg', // Perhatikan, saya tambahkan ekstensi '.jpg'
            'bio' => 'An Irish novelist acclaimed for Normal People and Conversations with Friends, known for her realistic portrayals of modern relationships and emotional intimacy.'
        ]);
    }
}
