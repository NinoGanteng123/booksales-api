<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Pulang',
                'description' => 'Kisah perjalanan Bujang dalam dunia shadow economy dan pencarian makna pulang.',
                'price' => 85000,
                'stock' => 25,
                'cover_photo' => 'pulang.jpg',
                'genre_id' => 1,
                'author_id' => 1,
            ],
            [
                'title' => 'Laskar Pelangi',
                'description' => 'Kisah inspiratif sepuluh anak Belitung yang berjuang meraih mimpi melalui pendidikan.',
                'price' => 79000,
                'stock' => 30,
                'cover_photo' => 'laskar_pelangi.jpg',
                'genre_id' => 5,
                'author_id' => 2,
            ],
            [
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'description' => 'Petualangan tahun pertama Harry Potter di Sekolah Sihir Hogwarts.',
                'price' => 120000,
                'stock' => 15,
                'cover_photo' => 'harry_potter.jpg',
                'genre_id' => 3,
                'author_id' => 3,
            ],
            [
                'title' => 'Murder on the Orient Express',
                'description' => 'Detektif Hercule Poirot menyelidiki pembunuhan misterius di atas kereta mewah Orient Express.',
                'price' => 95000,
                'stock' => 20,
                'cover_photo' => 'murder_orient_express.jpg',
                'genre_id' => 4,
                'author_id' => 4,
            ],
            [
                'title' => 'Bumi Manusia',
                'description' => 'Novel sejarah yang mengisahkan perjuangan Minke di era kolonial Hindia Belanda.',
                'price' => 110000,
                'stock' => 18,
                'cover_photo' => 'bumi_manusia.jpg',
                'genre_id' => 1,
                'author_id' => 5,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
