<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    private $genres = [
        [
            'id' => 1,
            'name' => 'Fiksi',
            'description' => 'Cerita rekaan atau imajinasi penulis.'
        ],
        [
            'id' => 2,
            'name' => 'Non-Fiksi',
            'description' => 'Buku berdasarkan fakta dan kejadian nyata.'
        ],
        [
            'id' => 3,
            'name' => 'Fantasi',
            'description' => 'Cerita dengan unsur sihir dan dunia imajinatif.'
        ],
        [
            'id' => 4,
            'name' => 'Misteri',
            'description' => 'Cerita seputar pemecahan teka-teki atau kasus.'
        ],
        [
            'id' => 5,
            'name' => 'Biografi',
            'description' => 'Kisah perjalanan hidup seorang tokoh.'
        ]
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}