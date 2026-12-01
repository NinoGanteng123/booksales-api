<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Tere Liye',
                'photo' => 'tere_liye.jpg',
                'bio' => 'Penulis novel populer asal Indonesia.',
            ],
            [
                'name' => 'Andrea Hirata',
                'photo' => 'andrea_hirata.jpg',
                'bio' => 'Penulis novel Laskar Pelangi.',
            ],
            [
                'name' => 'J.K. Rowling',
                'photo' => 'jk_rowling.jpg',
                'bio' => 'Penulis seri fantasi Harry Potter.',
            ],
            [
                'name' => 'Agatha Christie',
                'photo' => 'agatha_christie.jpg',
                'bio' => 'Penulis novel misteri dan detektif terkenal.',
            ],
            [
                'name' => 'Pramoedya Ananta Toer',
                'photo' => 'pramoedya.jpg',
                'bio' => 'Sastrawan legendaris Indonesia penulis Bumi Manusia.',
            ],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
