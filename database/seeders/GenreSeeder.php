<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            [
                'name' => 'Fiksi',
                'description' => 'Cerita rekaan atau imajinasi penulis.',
            ],
            [
                'name' => 'Non-Fiksi',
                'description' => 'Buku berdasarkan fakta dan kejadian nyata.',
            ],
            [
                'name' => 'Fantasi',
                'description' => 'Cerita dengan unsur sihir dan dunia imajinatif.',
            ],
            [
                'name' => 'Misteri',
                'description' => 'Cerita seputar pemecahan teka-teki atau kasus.',
            ],
            [
                'name' => 'Biografi',
                'description' => 'Kisah perjalanan hidup seorang tokoh.',
            ],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }
    }
}
